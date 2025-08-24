<script type="text/x-template" id="page-filters-tpl">
    <div class="row mb-4">

        <div class="col-12 mb-2">
            <div class="row mx-n3">
                <div class="px-3 col-auto fs-16">
                    <strong>@lang('label.table_filter')</strong>
                </div>
                <div class="px-3 col-auto d-flex align-items-center">
                    <a href="javascript:;" @click="resetFilter">@lang('label.reset_search_condition')</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">@relativeInclude('includes.property_type')</div>
        <div class="col-md-6"></div>
        <div class="col-md-6">@relativeInclude('includes.report_bug')</div>
        <div class="col-md-6">@relativeInclude('includes.update_date')</div>
        <div class="col-md-6">@relativeInclude('includes.id')</div>
        <div class="col-md-6">@relativeInclude('includes.location')</div>
        <div class="col-md-6">@relativeInclude('includes.price')</div>
        <div class="col-md-6">@relativeInclude('includes.surface_area')</div>
        <div class="col-md-6">@relativeInclude('includes.land_area')</div>
        <div class="col-md-6">@relativeInclude('includes.property_status')</div>
        <div class="col-md-6">@relativeInclude('includes.photo')</div>
        <div class="col-md-6">@relativeInclude('includes.flyer')</div>

        <!-- Separator - Start -->
        <div class="col-12"><hr class="mt-4 mb-3"/></div>
        <!-- Separator - End -->

        <!-- Order filter - Start -->
        <div class="col-md-6">
            <filter-order v-model.number="filter.order" :options="$store.state.preset.orders"
                :direction.sync="filter.direction" @change="applyFilter(true)">
            </filter-order>
        </div>
        <!-- Order filter - End -->

        <!-- Order direction filter - Start -->
        <div class="col-md-6">
            <filter-perpage v-model.number="filter.perpage" @change="applyFilter"></filter-perpage>
        </div>
        <!-- Order direction filter - End -->

    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        // ----------------------------------------------------------------------
        // Filters
        // ----------------------------------------------------------------------
        Vue.component( 'Filters', {
            // ------------------------------------------------------------------
            props: [],
            template: '#page-filters-tpl',
            // ------------------------------------------------------------------
            data: function(){
                // --------------------------------------------------------------
                var data = {
                    filter: {},
                    defaultFilter: {
                        id: null, location: '', priceMin: '', priceMax: '',
                        landAreaMin: '', landAreaMax: '',
                        surfaceAreaMin: '', surfaceAreaMax: '', updateDateStart: '',
                        updateDateEnd: '', propertyStatus: '',
                        order: '', direction: null,
                        page: 1, perpage: 10
                    },
                    condition: {
                        photoTrue: '', photoFalse: '',
                        flyerTrue: '', flyerFalse: '',
                        reportBugTrue: '', reportBugFalse: '',
                    }
                };
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Replicate the route query
                // --------------------------------------------------------------
                var query = this.$route.query;
                data.filter = io.assign({}, data.defaultFilter, query );
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                return data;
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // On mounted hook
            // ------------------------------------------------------------------
            mounted: function(){},
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Computed properties
            // ------------------------------------------------------------------
            computed: {
                // --------------------------------------------------------------
                // Route query
                // --------------------------------------------------------------
                query: function(){ return this.$route.query },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // ID filter model
                // --------------------------------------------------------------
                filterId: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'id' ))},
                    set: function( value ){ this.filter.id = value }
                },

                // --------------------------------------------------------------
                // Report Bug filter model true
                // --------------------------------------------------------------
                filterReportBugTrue: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'bugTrue' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.bugTrue = false;
                        else delete query.bugTrue;
                        if( value ) Vue.delete( this.filter, 'bugTrue');
                        else Vue.set( this.filter, 'bugTrue', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },

                // --------------------------------------------------------------
                // Report Bug filter model false
                // --------------------------------------------------------------
                filterReportBugFalse: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'bugFalse' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.bugFalse = false;
                        else delete query.bugFalse;
                        if( value ) Vue.delete( this.filter, 'bugFalse');
                        else Vue.set( this.filter, 'bugFalse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },

                // --------------------------------------------------------------
                // Flyer filter model true
                // --------------------------------------------------------------
                filterFlyerTrue: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'flyerTrue' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.flyerTrue = false;
                        else delete query.flyerTrue;
                        if( value ) Vue.delete( this.filter, 'flyerTrue');
                        else Vue.set( this.filter, 'flyerTrue', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },

                // --------------------------------------------------------------
                // Flyer filter model false
                // --------------------------------------------------------------
                filterFlyerFalse: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'flyerFalse' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.flyerFalse = false;
                        else delete query.flyerFalse;
                        if( value ) Vue.delete( this.filter, 'flyerFalse');
                        else Vue.set( this.filter, 'flyerFalse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },

                // --------------------------------------------------------------
                // Photo filter model true
                // --------------------------------------------------------------
                filterPhotoTrue: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'photoTrue' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.photoTrue = false;
                        else delete query.photoTrue;
                        if( value ) Vue.delete( this.filter, 'photoTrue');
                        else Vue.set( this.filter, 'photoTrue', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------
                // Photo filter model false
                // --------------------------------------------------------------
                filterPhotoFalse: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'photoFalse' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.photoFalse = false;
                        else delete query.photoFalse;
                        if( value ) Vue.delete( this.filter, 'photoFalse');
                        else Vue.set( this.filter, 'photoFalse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },

                // --------------------------------------------------------------
                // Land filter model
                // --------------------------------------------------------------
                filterLand: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'land' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.land = false;
                        else delete query.land;
                        if( value ) Vue.delete( this.filter, 'land');
                        else Vue.set( this.filter, 'land', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // New house filter model
                // --------------------------------------------------------------
                filterNewHouse: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'newHouse' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.newHouse = false;
                        else delete query.newHouse;
                        if( value ) Vue.delete( this.filter, 'newHouse');
                        else Vue.set( this.filter, 'newHouse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Second house filter model
                // --------------------------------------------------------------
                filterSecondHouse: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'secondHouse' ))},
                    set: function( value ){                        
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.secondHouse = false;
                        else delete query.secondHouse;
                        if( value ) Vue.delete( this.filter, 'secondHouse');
                        else Vue.set( this.filter, 'secondHouse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },

                // --------------------------------------------------------------
                // Minimum price filter model
                // --------------------------------------------------------------
                filterPriceMin: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'priceMin' ))},
                    set: function( value ){ this.filter.priceMin = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Maximum price filter model
                // --------------------------------------------------------------
                filterPriceMax: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'priceMax' ))},
                    set: function( value ){ this.filter.priceMax = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Minimum surface area filter model
                // --------------------------------------------------------------
                filterSurfaceAreaMin: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'surfaceAreaMin' ))},
                    set: function( value ){ this.filter.surfaceAreaMin = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Maximum surface area filter model
                // --------------------------------------------------------------
                filterSurfaceAreaMax: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'surfaceAreaMax' ))},
                    set: function( value ){ this.filter.surfaceAreaMax = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Minimum Land area filter model
                // --------------------------------------------------------------
                filterLandAreaMin: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'landAreaMin' ))},
                    set: function( value ){ this.filter.landAreaMin = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Maximum Land area filter model
                // --------------------------------------------------------------
                filterLandAreaMax: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'landAreaMax' ))},
                    set: function( value ){ this.filter.landAreaMax = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Date range model.
                // In this example, this will apply the selected range
                // to filter.start and filter.end.
                // --------------------------------------------------------------
                filterDateRange: {
                    get: function(){ return [ this.filter.start, this.filter.end ]},
                    set: function( value ){
                        if( value.length && value.length == 2 ){
                            Vue.set( this.filter, 'start', value[0]);
                            Vue.set( this.filter, 'end', value[1]);
                        }
                    }
                }
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Call to action methods
            // ------------------------------------------------------------------
            methods: {
                // --------------------------------------------------------------
                // Navigate to a new route
                // --------------------------------------------------------------
                navigate: function( query ){
                    this.$router.push({ name: 'index', query: query }).catch( function(e){});
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Reset filter
                // --------------------------------------------------------------
                resetFilter: function(){
                    this.filter = io.cloneDeep( this.defaultFilter );
                    this.$router.push({ name: 'index', query: {}}).catch( function(){});
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Apply the filter with throttling by 500ms
                // --------------------------------------------------------------
                applyFilter: io.throttle( function( resetPage ){
                    // ----------------------------------------------------------
                    // Pick only filters that is not null or not empty string
                    // ----------------------------------------------------------
                    var filters = io.pickBy( this.filter, function( filter ){
                        if( io.isString( filter )) return io.trim( filter ).length;
                        else return !io.isNull( filter );
                    });
                    // ----------------------------------------------------------

                    // ----------------------------------------------------------
                    // If filter needs to reset the page
                    // ----------------------------------------------------------
                    if( resetPage ) filters.page = 1;
                    // ----------------------------------------------------------

                    // ----------------------------------------------------------
                    this.navigate( filters );
                    console.log(filters);
                    // ----------------------------------------------------------
                }, 500 );
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Wacthers
            // ------------------------------------------------------------------
            watch: {
                $route: function( to, from ){
                    // ----------------------------------------------------------
                    // Reset direction when order is not defined
                    // ----------------------------------------------------------
                    var order = io.get( to.query, 'order' );
                    console.log(order);
                    if( !order ){
                        var query = io.cloneDeep( to.query );
                        delete( query.direction );
                        this.$router.push({  name: 'index', query: query }).catch( function(e){});
                    }
                    // ----------------------------------------------------------
                }
            }
            // ------------------------------------------------------------------
        });
        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>

