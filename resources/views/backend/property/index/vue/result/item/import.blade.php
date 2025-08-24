<script type="text/x-template" id="tablelike-result-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0">
        <div class="row mx-0">

            <!-- Property bug report - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-60px">
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.report_bug')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ !property.is_bug_report ? "ー": "@lang('label.report_display')"}}</div>
                    </div>
                </div>
            </div>
            <!-- Property bug report - End -->

            <!-- Update date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.update_date_and_time')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ property.ja.updated_at }}</div>
                    </div>
                </div>
            </div>
            <!-- Update date column - End -->

            <!-- Property type column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.property_type')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2" v-if="property.property_types_id">
                            @{{ property.property_type.label }}</div>
                        <div class="py-2 px-2" v-else>-</div>
                    </div>
                </div>
            </div>
            <!-- Property type column - End -->

            <!-- Property number column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                <div class="border-top d-xl-none"></div>
                <div class="row h-100 mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.property_id')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <div>
                                <p>@lang('label.tochi_search') : @{{ property.id }}</p>
                            </div>
                            <div v-for="publisher in publishers" :key="publisher.id">
                                <p>@{{ publisher.publication_destination }} : @{{ publisher.property_number }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Property number column - End -->

            <!-- Location column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class=" py-0 px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.location')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ property.location }}</div>
                    </div>
                </div>
            </div>
            <!-- Location column - End -->

            <!-- Separator on medium layout - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Separator on medium layout - End -->

            <!-- Selling Price column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.selling_price')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <display-price :min="property.minimum_price" :max="property.maximum_price"></display-price>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Selling Price column - End -->

            <!-- Land/Surface Area column - Start (ADT-B21-5) -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.land_surface_area') (@lang('label.tsubo'))</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <property-area-group :property="property"></property-area-group>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Land Area column - End -->

            <!-- Zoning Type column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-180px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">
                            <div>@lang('label.zoning_type')</div>
                            <div>@lang('label.building_land_ratio')</div>
                            <div>@lang('label.floorspace_land_ratio')</div>
                            <div>@lang('label.land_classification')</div>
                        </div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <!-- Zoning Type column -->
                            <div v-if="property.zoning_types_id != null">@{{ property.zone_type.label }}</div>
                            <div v-else> ー </div>
                            <!-- Building Land Ratio -->
                            <div>@{{ property.building_land_ratio ? decToPercent(property.building_land_ratio) + '%' : 'ー' }}</div>
                            <!-- Floorspace Land Ratio -->
                            <div>@{{ property.floor_land_ratio ? decToPercent(property.floor_land_ratio) + '%' : 'ー' }}</div>
                            <!-- Classification Land Ratio -->
                            <div v-if="property.property_classifications_id != null">@{{ property.property_classification.label }}</div>
                            <div v-else> ー </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Zoning Type  column - End -->


            <!-- Property Status column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.status')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <div>@{{ property.property_status.label }}</div>
                            <div v-for="publisher in publishers" :key="publisher.id">
                                <a v-if="publisher.url != '' && publisher.url != null"  :href="publisher.url" target="_blank">@{{ publisher.publication_destination }}</a>
                                <p v-else>@{{ publisher.publication_destination }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Property Status column - End -->

            <!-- Separator on medium layout - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Separator on medium layout - End -->

            <!-- Property Photo column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <div class="row h-100 mx-0 my-auto flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.photo')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2 h-100 text-center">
                            <i v-if="hasPhoto" class="fal fa-circle"></i>
                            <i v-else class="fal fa-times"></i>
                            <br>
                            <button :disabled="disableButton" :class="disableButton ? 'disabled' : '' " class="btn btn-sm btn-info" style="font-size: 9px;" @click="showPhotoModal">@lang('label.upload_button')</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Property Photo column - Start -->

            <!-- Property Flyer column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <div class="row h-100 mx-0 my-auto flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.flyer')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2 h-100 text-center">
                            <i v-if="hasFlyer" class="fal fa-circle"></i>
                            <i v-else class="fal fa-times"></i>
                            <br>
                            <button :disabled="disableButton" :class="disableButton ? 'disabled' : '' " class="btn btn-sm btn-info" style="font-size: 9px;" @click="showFlyerModal">@lang('label.upload_button')</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Property Flyer column - Start -->

            <!-- Control column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-120px border-right d-xl-none bg-light">
                        <div class="py-2 px-2"></div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden d-flex align-items-center justify-content-center">

                        <div class="py-2 px-2">
                            <div class="row mx-n1 justify-content-center">
                                <div class="px-1 col-auto">
                                    <a target="_blank" class="btn btn-sm btn-info fs-12" :href="property.url.view">
                                        <i class="far fa-external-link-square"></i>
                                    </a>
                                    <a :target="disableButton ? '' : '_blank' " class="btn btn-sm btn-info fs-12" :class="disableButton ? 'disabled' : '' " :href="editPage">
                                        <i class="far fa-edit"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Control column - End -->

        </div>
        <div class="border-bottom d-xl-none"></div>

        <PropertyModal ref="photoModal" type="photo" :property="property"
            :opened="isOpened.photo" :status-options="propertyStatusOptions" :status.sync="propertyStatus" />

        <PropertyModal ref="flyerModal" type="flyer" :property="property"
            :opened="isOpened.flyer" :status-options="propertyStatusOptions" :status.sync="propertyStatus" />

    </div>
</script>

@include('vue.components.display-price.import')
@include('vue.components.display-area.import')
@include('vue.components.property-area-group.import')

<script> @minify
    (function( $, io, document, window, undefined ){
        // ----------------------------------------------------------------------
        // Result item
        // ----------------------------------------------------------------------
        Vue.component( 'ResultItem', {
            // ------------------------------------------------------------------
            props: [ 'value', 'index' ],
            template: '#tablelike-result-item-tpl',
            // ------------------------------------------------------------------
            data: function(){
                // --------------------------------------------------------------
                var data = {
                    isOpened: {
                        photo: false,
                        flyer: false,
                    },
                    finishPublish: 5,

                    propertyStatus: io.get( this.value, 'property_status.name' ),
                    propertyStatusOptions: io.cloneDeep( io.get( this.$store.state, 'preset.status' )),
                };
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                return data;
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Computed properties
            // ------------------------------------------------------------------
            computed: {
                // --------------------------------------------------------------
                // Current property item
                // --------------------------------------------------------------
                property: function(){ return this.value },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // If property has photo
                // --------------------------------------------------------------
                hasPhoto : function(){ return this.property.property_photos.length >= 1 },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // If property has flyer
                // --------------------------------------------------------------
                hasFlyer : function(){ return this.property.property_flyers.length >= 1 },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // User properties
                // --------------------------------------------------------------
                role: function(){
                    var roleName = io.get( this.user, 'role.name' );
                    return io.startCase( io.lowerCase( roleName ));
                },
                company: function(){ return io.get( this.user, 'company.company_name' )},
                status: function(){ return io.parseInt( io.get( this.user, 'is_active' ))},
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Publisher
                // --------------------------------------------------------------
                publishers: function(){ return io.get( this.property, 'property_publish' ) || []},
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Page URLs
                // Comes from laravel model accessor
                // --------------------------------------------------------------
                editPage: function(){
                    if(this.property.property_statuses_id == this.finishPublish){
                        return 'javascript:void(0)';
                    } else{
                        return io.get( this.value, 'url.edit' );
                    }

                },
                disableButton: function(){
                    if(this.property.property_statuses_id == this.finishPublish){
                        return true;
                    } else{
                        return false;
                    }
                },
                viewPage: function(){ return io.get( this.value, 'url.view' )},
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Call to action methods
            // ------------------------------------------------------------------
            methods: {
                // ======= FROM DEV_MAIN
                showPhotoModal(){
                    var vm = this;

                    var url = @json(route('api.property.publish.company'));
                    var request = axios.post(url, {
                        id: vm.property.id,
                    });
                    // ------------------------------------------------------
                    // On success
                    // ------------------------------------------------------
                    request.then(function(response) {
                        vm.$store.state.selection = response.data.publishingSelection;
                        vm.$store.state.property = response.data.property;
                        vm.$store.state.publishing.options = response.data.publishingOptions;
                        vm.$store.state.publishing.customer = response.data.publishingCustomer;
                        vm.$store.state.template = response.data.template;

                        vm.$store.state.preset.company.homeMaker = response.data.company.homeMaker;
                        vm.$store.state.preset.company.realEstate = response.data.company.realEstate;

                        var element = vm.$refs.photoModal.$el;
                        vm.isOpened.photo = true;
                        $(element).modal('show').on( 'hidden.bs.modal', function(){
                            vm.isOpened.photo = false;
                        });
                    });
                },

                showFlyerModal(){
                    var vm = this;

                    var url = @json(route('api.property.publish.company'));
                    var request = axios.post(url, {
                        id: vm.property.id,
                    });
                    // ------------------------------------------------------
                    // On success
                    // ------------------------------------------------------
                    request.then(function(response) {
                        vm.$store.state.selection = response.data.publishingSelection;
                        vm.$store.state.property = response.data.property;
                        vm.$store.state.publishing.options = response.data.publishingOptions;
                        vm.$store.state.publishing.customer = response.data.publishingCustomer;
                        vm.$store.state.template = response.data.template;

                        vm.$store.state.preset.company.homeMaker = response.data.company.homeMaker;
                        vm.$store.state.preset.company.realEstate = response.data.company.realEstate;

                        var element = vm.$refs.flyerModal.$el;

                        vm.isOpened.flyer = true;
                        $(element).modal('show').on( 'hidden.bs.modal', function(){
                            vm.isOpened.flyer = false;
                        });
                    });
                    // ======= END FROM DEV_MAIN
                },
                decToPercent(value){
                    const result = parseFloat(value);
                    return result;
                }
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Wacthers
            // ------------------------------------------------------------------
            watch: {

                // Limit property status options
                // when the current property status is partly-finished
                // --------------------------------------------------------------
                propertyStatus: {
                    immediate: true,
                    handler: function( propertyStatus ){
                        var options = this.propertyStatusOptions;
                        var isPropertyPartlyPublished = 'PARTLY_PUBLISHED' === propertyStatus;

                        io.each( options, function( option ){

                            var isDisabled = false;
                            var isOptionPublished = option.name === 'published';
                            var isOptionPartlyPublished = option.name === 'partlyPublished';

                            if( isPropertyPartlyPublished && !isOptionPublished && !isOptionPartlyPublished ){
                                isDisabled = true;
                            }

                            if( !isPropertyPartlyPublished && isOptionPartlyPublished ){
                                isDisabled = true;
                            }

                            Vue.set( option, 'disabled', isDisabled );
                        });
                    }
                },
                // --------------------------------------------------------------

            }
            // ------------------------------------------------------------------
        });
        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>

