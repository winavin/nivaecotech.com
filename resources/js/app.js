import EmblaCarousel from 'embla-carousel'
import AutoScroll from 'embla-carousel-auto-scroll'

function initEmbla() {
    const emblaNode = document.querySelector('.embla__viewport')
    if (emblaNode) {
        const options = { loop: true }
        const plugins = [
            AutoScroll({ 
                playOnInit: true, 
                speed: 1,
                stopOnInteraction: false
            })
        ]
        EmblaCarousel(emblaNode, options, plugins)
    }
}

/**
 * Disable browser autofill globally across all input boxes and forms.
 */
function disableAutofill(container = document) {
    const root = container.querySelectorAll ? container : document;
    
    // 1. Set autocomplete="off" on all form elements
    const forms = root.querySelectorAll('form');
    forms.forEach(form => {
        form.setAttribute('autocomplete', 'off');
    });

    // 2. Set autocomplete="off" or "new-password" on input elements
    const inputs = root.querySelectorAll('input:not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="checkbox"]):not([type="radio"]):not([type="file"])');
    inputs.forEach(input => {
        const type = input.getAttribute('type');
        if (type === 'password') {
            input.setAttribute('autocomplete', 'new-password');
        } else {
            input.setAttribute('autocomplete', 'off');
        }
    });
}

function initAutofillPrevention() {
    disableAutofill();

    // Ensure focused inputs strictly retain autocomplete="off" / "new-password"
    document.addEventListener('focusin', (e) => {
        if (e.target && e.target.tagName === 'INPUT') {
            const type = e.target.getAttribute('type');
            if (!['hidden', 'submit', 'button', 'checkbox', 'radio', 'file'].includes(type)) {
                if (type === 'password') {
                    e.target.setAttribute('autocomplete', 'new-password');
                } else {
                    e.target.setAttribute('autocomplete', 'off');
                }
            }
        }
    }, true);

    // Watch for dynamically added inputs (Livewire modals, components, morph updates)
    const observer = new MutationObserver((mutations) => {
        for (const mutation of mutations) {
            for (const node of mutation.addedNodes) {
                if (node.nodeType === 1) {
                    if (node.tagName === 'INPUT') {
                        const type = node.getAttribute('type');
                        if (!['hidden', 'submit', 'button', 'checkbox', 'radio', 'file'].includes(type)) {
                            node.setAttribute('autocomplete', type === 'password' ? 'new-password' : 'off');
                        }
                    } else if (node.querySelectorAll) {
                        disableAutofill(node);
                    }
                }
            }
        }
    });

    if (document.body) {
        observer.observe(document.body, { childList: true, subtree: true });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initEmbla();
    initAutofillPrevention();
});

document.addEventListener('livewire:navigated', () => {
    initEmbla();
    disableAutofill();
});

