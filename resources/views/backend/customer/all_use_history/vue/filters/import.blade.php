<script type="text/x-template" id="page-filters-tpl">
    <div class="row mb-4">
        <div class="col-12 mb-2">
            <div class="row mx-n3">
                <div class="px-3 col-auto fs-16">
                    <strong>@lang('label.table_filter')</strong>
                </div>
                <div class="px-3 col-auto d-flex align-items-center">
                    <a href="#" @click.prevent="resetFilter(true)">@lang('label.reset_search_codition')</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">@relativeInclude('includes.date')</div>
        <div class="col-md-6">@relativeInclude('includes.name')</div>
        <div class="col-md-6">@relativeInclude('includes.action')</div>
        <div class="col-md-6">@relativeInclude('includes.property_type')</div>
        <div class="col-md-6">@relativeInclude('includes.location')</div>
        <div class="col-md-6">@relativeInclude('includes.build')</div>
        <div class="col-12"></div>
        <div class="col-md-6">
            <filter-company v-model.number="filterCorporate" source="{{ route( 'api.company.all' )}}"
                :person.sync="filter.person">
            </filter-company>
        </div>
        <div class="col-md-6">
            <filter-person v-model.number="filterPerson" source="{{ route( 'api.company.persons.users' )}}"
                :company="filter.corporate">
            </filter-person>
        </div>
        <div class="col-12"><hr class="mt-4 mb-3"/></div>
        <div class="col-md-6">
            <filter-order v-model.number="filter.order" :options="$store.state.preset.orders"
                :direction.sync="filter.direction" @change="applyFilter(true)">
            </filter-order>
        </div>
        <div class="col-md-6">
            <filter-perpage v-model.number="filter.perpage"></filter-perpage>
        </div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        // Filters
        Vue.component( 'Filters', {
            props: [],
            template: '#page-filters-tpl',
            data: function(){
                var data = {
                    filter: {},
                    defaultFilter: {
                        min: null, max: null, search: '',
                        person: '', corporate: '', status: '',
                        company:'', order: '', direction: null,
                        page: 1, perpage: 10
                    }
                };
                // Replicate the route query
                var query = this.$route.query;
                data.filter = io.assign({}, data.defaultFilter, query );
                return data;
            },
            // --------------------------------------------------------------
            // On mounted hook
            // --------------------------------------------------------------
            mounted: function(){},
            // --------------------------------------------------------------
            // Computed properties
            // --------------------------------------------------------------
            computed: {
                // --------------------------------------------------------------
                // Route query
                // --------------------------------------------------------------
                query: function(){ return this.$route.query},
                // --------------------------------------------------------------
                // Land filter model
                // --------------------------------------------------------------
                filterLand: {
                    get: function(){ return io.get( this.query, 'land' )},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( value ) query.land = true;
                        else delete query.land;
                        if( !value ) Vue.delete( this.filter, 'land');
                        else Vue.set( this.filter, 'land', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // New house filter model
                // --------------------------------------------------------------
                filterNewHouse: {
                    get: function(){ return io.get( this.query, 'newHouse' )},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( value ) query.newHouse = true;
                        else delete query.newHouse;
                        if( !value ) Vue.delete( this.filter, 'newHouse');
                        else Vue.set( this.filter, 'newHouse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Second house filter model
                // --------------------------------------------------------------
                filterSecondHouse: {
                    get: function(){ return io.get( this.query, 'secondHouse' )},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( value ) query.secondHouse = true;
                        else delete query.secondHouse;
                        if( !value ) Vue.delete( this.filter, 'secondHouse');
                        else Vue.set( this.filter, 'secondHouse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------
                // Filter Status
                // --------------------------------------------------------------
                filterStatus: {
                    get: function(){ return io.get(this.filter, 'status')},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( value ) {
                            query.status = value;
                            this.filter.status = value;
                        }
                        else delete query.status;
                        this.navigate(query);
                    }
                },
                // --------------------------------------------------------------
                // Filter Corporate
                // --------------------------------------------------------------
                filterCorporate: {
                    get: function(){ return io.get(this.filter, 'corporate')},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( value ) {
                            query.corporate = value;
                            this.filter.corporate = value;
                            //delete query string person and filter person if corporate change
                            delete query.person;
                            this.filter.person = null;
                        }
                        else{
                            this.filter.corporate = null;
                            delete query.corporate;
                            //delete query string person and filter person if corporate null
                            delete query.person;
                            this.filter.person = null;
                        }
                        this.navigate(query);
                    }
                },
                // --------------------------------------------------------------
                // Filter Person
                // --------------------------------------------------------------
                filterPerson: {
                    get: function(){ return io.get(this.filter, 'person')},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( value ) {
                            query.person = value;
                            this.filter.person = value;
                        }
                        else delete query.person;
                        this.navigate(query);
                    }
                },
            },
            // --------------------------------------------------------------
            // Call to action methods
            // --------------------------------------------------------------
            methods: {
                // --------------------------------------------------------------
                // Navigate
                // --------------------------------------------------------------
                navigate: function( query ){
                    this.$router.push({ name: 'index', query: query }).catch( function(e){});
                },
                // --------------------------------------------------------------
                // RESET FILTER
                // --------------------------------------------------------------
                resetFilter: function( clear ){
                    this.filter = io.cloneDeep( this.defaultFilter );
                    if( clear ) this.$router.push({ name: 'index', query: {}}).catch( function(){});
                    else this.applyFilter();
                },
                // --------------------------------------------------------------
                // APPLY FILTER
                // --------------------------------------------------------------
                applyFilter: io.throttle( function( resetPage ){
                    var filters = io.pickBy( this.filter, function( filter ){
                        if( io.isString( filter )) return io.trim( filter ).length;
                        else return !io.isNull( filter );
                    });
                    if( resetPage ) filters.page = 1;
                    this.navigate( filters );
                }, 500 );
            },

            // --------------------------------------------------------------
            // WATCH
            // --------------------------------------------------------------
            watch: {
                $route: function( to, from ){
                    // Reset direction when order is not defined
                    var order = io.get( to.query, 'order' );
                    if( !order ){
                        var query = io.cloneDeep( to.query );
                        delete( query.direction );
                        this.$router.push({  name: 'index', query: query }).catch( function(e){});
                    }
                },
            }
        });
    }( jQuery, _, document, window ));
@endminify </script>

