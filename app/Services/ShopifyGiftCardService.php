<?php

namespace App\Services;

use GuzzleHttp\ClientInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RuntimeException;
use Shopify\App\ShopifyApp;

class ShopifyGiftCardService
{
    private const string GIFT_CARD_CREATE_MUTATION = <<<'GRAPHQL'
        mutation giftCardCreate($input: GiftCardCreateInput!) {
          giftCardCreate(input: $input) {
            giftCard {
              id
              maskedCode
            }
            giftCardCode
            userErrors {
              field
              code
              message
            }
          }
        }
        GRAPHQL;

    private const string SHOP_CURRENCY_QUERY = <<<'GRAPHQL'
        query {
          shop {
            currencyCode
          }
        }
        GRAPHQL;

    /**
     * Seconds subtracted from the token lifetime so a cached token is never used right before it expires.
     */
    private const int TOKEN_EXPIRY_BUFFER_SECONDS = 300;

    public function __construct(private readonly ?ClientInterface $httpClient = null) {}

    /**
     * Create a Shopify gift card with the given value (in the store's currency) and return its full code.
     */
    public function createGiftCard(float|int|string $amount, ?string $note = null): string
    {
        $this->ensureConfigured();
        $this->ensureStoreCurrency();

        $input = array_filter([
            'initialValue' => number_format((float) $amount, 2, '.', ''),
            'note' => $note,
        ], fn (?string $value): bool => $value !== null);

        $data = $this->query(self::GIFT_CARD_CREATE_MUTATION, ['input' => $input]);

        $userErrors = $data['giftCardCreate']['userErrors'] ?? [];

        if ($userErrors !== []) {
            throw new RuntimeException('Shopify gift card creation failed: '.collect($userErrors)->pluck('message')->implode('; '));
        }

        $code = $data['giftCardCreate']['giftCardCode'] ?? null;

        if (! is_string($code) || $code === '') {
            throw new RuntimeException('Shopify gift card creation returned no gift card code.');
        }

        return $code;
    }

    /**
     * Get an Admin API access token using the client credentials grant, cached until shortly before it expires.
     */
    public function accessToken(): string
    {
        $cacheKey = 'shopify:access_token:'.$this->shop().':'.config('services.shopify.client_id');

        $cachedToken = Cache::get($cacheKey);

        if (is_string($cachedToken) && $cachedToken !== '') {
            return $cachedToken;
        }

        $result = $this->shopifyApp()->exchangeUsingClientCredentials(
            shop: $this->shop(),
            httpClient: $this->httpClient,
        );

        if (! $result->ok || $result->accessToken === null) {
            throw new RuntimeException("Failed to obtain Shopify access token: {$result->log->code} - {$result->log->detail}");
        }

        $secondsUntilExpiry = $result->accessToken->expires !== null
            ? (int) now()->diffInSeconds(Carbon::parse($result->accessToken->expires))
            : 86399;

        Cache::put($cacheKey, $result->accessToken->token, max(60, $secondsUntilExpiry - self::TOKEN_EXPIRY_BUFFER_SECONDS));

        return $result->accessToken->token;
    }

    /**
     * Shopify issues gift cards in the store's default currency, so the store currency must match the expected one.
     */
    private function ensureStoreCurrency(): void
    {
        $cacheKey = 'shopify:currency:'.$this->shop();
        $expectedCurrency = strtoupper(config('services.shopify.gift_card_currency'));

        $storeCurrency = Cache::rememberForever(
            $cacheKey,
            fn (): ?string => $this->query(self::SHOP_CURRENCY_QUERY)['shop']['currencyCode'] ?? null,
        );

        if ($storeCurrency !== $expectedCurrency) {
            Cache::forget($cacheKey);

            throw new RuntimeException("Shopify store currency is [{$storeCurrency}], expected [{$expectedCurrency}].");
        }
    }

    /**
     * @param  array<string, mixed>|null  $variables
     * @return array<string, mixed>
     */
    private function query(string $query, ?array $variables = null): array
    {
        $result = $this->shopifyApp()->adminGraphQLRequest(
            query: $query,
            shop: $this->shop(),
            accessToken: $this->accessToken(),
            apiVersion: config('services.shopify.api_version'),
            variables: $variables,
            httpClient: $this->httpClient,
        );

        if (! $result->ok) {
            throw new RuntimeException("Shopify GraphQL request failed: {$result->log->code} - {$result->log->detail}");
        }

        return $result->data ?? [];
    }

    private function shopifyApp(): ShopifyApp
    {
        return new ShopifyApp(
            clientId: config('services.shopify.client_id'),
            clientSecret: config('services.shopify.client_secret'),
        );
    }

    /**
     * The shop name the Shopify package expects, e.g. "my-store" for "my-store.myshopify.com".
     */
    private function shop(): string
    {
        return Str::of(config('services.shopify.shop_domain'))
            ->after('://')
            ->before('.myshopify.com')
            ->toString();
    }

    private function ensureConfigured(): void
    {
        foreach (['shop_domain', 'client_id', 'client_secret', 'api_version'] as $key) {
            if (blank(config("services.shopify.{$key}"))) {
                throw new RuntimeException("Shopify is not configured: missing services.shopify.{$key}.");
            }
        }
    }
}
