<script type="text/x-template" id="generic-display-land-area-tpl">

    <!-- When both empty - Start -->
    <span v-if="isMinResultIsEmpty && isMaxResultIsEmpty"></span>
    <!-- When both empty - End -->

    <span v-else> (
        <!-- Min price - Start -->
        <span>坪単価</span>
        <template v-if="minResult != 0">
            <span>@{{ minResult }}</span><span>万円</span>
        </template>
        <!-- Min price - End -->

        <span v-if="!isMinResultIsEmpty && !isMaxResultIsEmpty">~</span>

        <!-- Max price - Start -->
        <template v-if="maxResult != 0">
            <span>@{{ maxResult }}</span><span>万円</span>
        </template>
        <!-- Max price - End -->
        )
    </span>
</script>

<script>
    @minify
        (function($, io, document, window, undefined) {
            Vue.component('DisplayLandArea', {
                // Template name
                template: '#generic-display-land-area-tpl',
                // Aavailable properties
                props: {
                    property: {
                        required: true,
                        default: null
                    },
                },
                // Computed properties
                computed: {
                    minimumPrice() {
                        let minPrice = Vue.filter('toMan')(this.property.minimum_price);
                        return minPrice;
                    },
                    maximumPrice() {
                        let maxPrice = Vue.filter('toMan')(this.property.maximum_price);
                        return maxPrice;
                    },
                    minimumLandArea() {
                        let minLandArea = Vue.filter('toTsubo')(this.property.minimum_land_area);
                        return minLandArea;
                    },
                    maximumLandArea() {
                        let maxLandArea = Vue.filter('toTsubo')(this.property.maximum_land_area);
                        return maxLandArea;
                    },

                    calculateMinPrice() {
                        if (this.minimumPrice == '' || this.minimumLandArea == '') {
                            return 0;
                        } else {
                            let minPrice = Math.floor(this.minimumPrice / this.minimumLandArea);
                            if (isNaN(minPrice)) {
                                return 0;
                            } else {
                                return minPrice;
                            }
                        }
                    },
                    calculateMaxPrice() {
                        if (this.maximumPrice == '' || this.maximumLandArea == '') {
                            return 0;
                        } else {
                            let minPrice = Math.floor(this.maximumPrice / this.maximumLandArea);
                            if (isNaN(minPrice)) {
                                return 0;
                            } else {
                                return minPrice;
                            }
                        }
                    },

                    minResult() {
                        return Math.min(this.calculateMinPrice, this.calculateMaxPrice);
                    },
                    maxResult() {
                        return Math.max(this.calculateMinPrice, this.calculateMaxPrice);
                    },
                    isMinResultIsEmpty() {
                        if (this.minResult === 0 || this.minResult === null || this.minResult === '') {
                            return true;
                        } else {
                            return false;
                        }
                    },
                    isMaxResultIsEmpty() {
                        if (this.maxResult === 0 || this.maxResult === null || this.maxResult === '') {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },

            });
        }(jQuery, _, document, window));
    @endminify
</script>
