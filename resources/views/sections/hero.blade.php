<section class="bg-white">

    <div class="w-full pb-[40px]">

        <div
            x-data="{
                active: 0,

                slides: [
                    {
                        image: '/images/slider1.jpg',
                        label: 'NEW ARRIVAL',
                        title: 'Artisan Craftsmanship,\nTimeless Comfort',
                        description: 'Discover handcrafted furniture designed to bring warmth, comfort, and timeless elegance to your home. Proudly crafting quality pieces since 2026.',
                       
                    },
                    {
                        image: '/images/slider2.png',
                        label: 'FEATURED COLLECTION',
                        title: 'Transform Your Space,\nElevate Your Life',
                        description: 'Furni is a furniture and home décor store based in Port Louis, Mauritius, offering thoughtfully designed pieces that inspire beautiful living spaces.',
                       
                    },
                    {
                        image: '/images/slider3.png',
                        label: 'BEST SELLERS',
                        title: 'Designed for Style,\nBuilt for Living',
                        description: 'Explore our carefully curated collection of furniture and home décor, combining modern design, everyday comfort, and exceptional craftsmanship.',
                        
                    }
                ],

                next() {
                    this.active = (this.active + 1) % this.slides.length;
                },

                prev() {
                    this.active = (this.active - 1 + this.slides.length) % this.slides.length;
                }
            }"

            x-init="setInterval(() => next(), 5000)"

            class="relative w-full h-[700px] overflow-hidden"
        >

            <template x-for="(slide, index) in slides" :key="index">

                <div
                    x-show="active === index"
                    x-transition.opacity.duration.700ms
                    class="absolute inset-0 w-full h-full"
                >

                    <!-- Background Image -->
                    <img
                        :src="slide.image"
                        class="w-full h-full object-cover"
                        alt="Slider"
                    >

                    <!-- Dark Overlay -->
                    <div class="absolute inset-0 bg-black/25"></div>

                    <!-- Content -->
                    <div class="absolute inset-0 flex items-center">

                        <div class="ml-[90px] lg:ml-[120px] max-w-[520px] text-white">

                            <!-- Small Label -->
                            <p
                                class="text-xs uppercase tracking-[3px] font-semibold mb-4"
                                x-text="slide.label">
                            </p>

                            <!-- Heading -->
                            <h1
                                class="text-4xl lg:text-5xl font-bold leading-[1.15] whitespace-pre-line">
                                <span x-text="slide.title"></span>
                            </h1>

                            <!-- Description -->
                            <p
                                class="mt-5 text-base lg:text-lg leading-7 text-white/90"
                                x-text="slide.description">
                            </p>


                               

                            </button>

                        </div>

                    </div>

                </div>

            </template>

            <!-- Previous -->
            <button
                @click="prev()"
                class="absolute left-8 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/80 hover:bg-white shadow text-3xl flex items-center justify-center">

                ‹

            </button>

            <!-- Next -->
            <button
                @click="next()"
                class="absolute right-8 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/80 hover:bg-white shadow text-3xl flex items-center justify-center">

                ›

            </button>

            <!-- Dots -->
            <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex gap-3">

                <template x-for="(slide, index) in slides" :key="index">

                    <button
                        @click="active = index"
                        class="w-3 h-3 rounded-full transition-all"
                        :class="active === index ? 'bg-white scale-125' : 'bg-white/50'">
                    </button>

                </template>

            </div>

        </div>

    </div>

</section>