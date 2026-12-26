import { onBeforeUnmount, onMounted, type ShallowRef } from 'vue';

/**
 * Calls back once, when most of the element is first on screen. The returned function cancels it.
 */
export function useFirstSeen(
    element: Readonly<ShallowRef<HTMLElement | null>>,
    onSeen: () => void,
): () => void {
    let observer: IntersectionObserver | undefined;

    const cancel = (): void => observer?.disconnect();

    onMounted(() => {
        if (!element.value) {
            return;
        }

        observer = new IntersectionObserver(
            (entries) => {
                if (entries.some(({ isIntersecting }) => isIntersecting)) {
                    cancel();
                    onSeen();
                }
            },
            { threshold: 0.6 },
        );
        observer.observe(element.value);
    });

    onBeforeUnmount(cancel);

    return cancel;
}
