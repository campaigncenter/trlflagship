import './bootstrap';

// Animation sequence for the intro frames
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('animation');
    if (!container) {
        return;
    }

    const byId = (id) => /** @type {HTMLElement|null} */ (document.getElementById(id));

    const welcome = byId('welcome');
    const frame1 = byId('frame1');
    const frame2 = byId('frame2');
    const frame3a = byId('frame3a');
    const frame3b = byId('frame3b');

    // Safety: if any are missing, bail out and remove the container to avoid blocking the UI
    if (!welcome || !frame1 || !frame2 || !frame3a || !frame3b) {
        container.remove();
        return;
    }

    const show = (el) => el.classList.remove('opacity-0');
    const hide = (el) => el.classList.add('opacity-0');

    // Ensure initial states (do not change positions/sizes, only opacity)
    hide(frame1);
    hide(frame2);
    hide(frame3a);
    hide(frame3b);

    // Slower timeline (ms)
    // 0ms: Fade in Welcome
    setTimeout(() => {
        show(welcome);
    }, 0);

    // 1000ms: Fade in Frame 1 and fade out Welcome
    setTimeout(() => {
        show(frame1);
        hide(welcome);
    }, 1000);

    // 2000ms: Fade in Frame 2
    setTimeout(() => {
        show(frame2);
    }, 2000);

    // 3000ms: Fade in both Frame 3 svgs
    setTimeout(() => {
        show(frame3a);
        show(frame3b);
    }, 3000);

    // 4250ms: Fade out Frame 1 and Frame 2
    setTimeout(() => {
        hide(frame1);
        hide(frame2);
    }, 4250);

    // 5500ms: Fade out entire animation container
    setTimeout(() => {
        container.classList.add('opacity-0');
    }, 4000);

    // 6500ms: Remove the animation node completely (after container transition finishes)
    setTimeout(() => {
        container.remove();
    }, 5000);
});
