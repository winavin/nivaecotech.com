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

document.addEventListener('DOMContentLoaded', initEmbla);
document.addEventListener('livewire:navigated', initEmbla);
