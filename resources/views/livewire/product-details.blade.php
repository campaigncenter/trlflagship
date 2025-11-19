<form wire:submit="save" class="flex flex-col gap-6 md:gap-8 xl:gap-10 2xl:gap-12">
    <div class="grid sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-6 sm:gap-8 xl:gap-10 2xl:gap-12">
        <flux:input wire:model="productName" label="Fashion Piece" type="text" placeholder="Fendi Beige Wool And Nylon Pullover" />

        <flux:autocomplete wire:model="brandName" label="Brand">
            @foreach ($brands as $brand)
                <flux:autocomplete.item>{{ $brand }}</flux:autocomplete.item>
            @endforeach
        </flux:autocomplete>
    </div>

    <div>
        <flux:file-upload wire:model="photos" label="Upload photos of your fashion piece" multiple="true">
            <flux:file-upload.dropzone
                    heading="Drop photos or click to browse"
                    text="JPG or PNG up to 30MB"
                    with-progress="true"
                    inline="true"
            />
        </flux:file-upload>

        <div class="flex mt-2 gap-2 flex-wrap">
            @foreach ($photos as $index => $photo)
                <div class="min-w-40 flex-1">
                    <flux:file-item
                            :heading="$photo->getClientOriginalName()"
                            :image="$photo->temporaryUrl()"
                            :size="$photo->getSize()"
                    >
                        <x-slot name="actions">
                            <flux:file-item.remove wire:click="removePhoto({{ $index }})" aria-label="{{ 'Remove photo: ' . $photo->getClientOriginalName() }}" />
                        </x-slot>
                    </flux:file-item>
                </div>
            @endforeach
        </div>
    </div>

    <div>
        <flux:button type="submit" class="bg-black! text-white! border-none!">Submit</flux:button>
    </div>
</form>