
{{-- Dependency components - Start --}}
@php
    $isLogin = Auth::guard("user")->user();
@endphp
@include('frontend.vue.property-label.import')
@include('frontend.vue.button-favorite.import')
{{-- Dependency components - End --}}

<script type="text/x-template" id="generic-property-card-container">
    <!-- Clickable card cointainer - Start -->
    <div class="content-list clickable d-flex flex-column flex-grow-1">
        <div class="content-list-header" @click="toPropertyDetail">
            <!-- History access date - Start -->
            <template v-if="accessDate">
                <p class="date-history">@{{ accessDate }}</p>
            </template>
            <!-- History access date - End -->

            <!-- Status - Start -->
              <!--<template v-if="status">
                <p class="date-history">@{{ status }}</p>
            </template>  -->
            <!-- Status - End -->

            <div class="row mx-n2 justify-content-between">
                <div class="px-2 col-auto">

                    <!-- Property location - Start -->
                    <h3 v-if="location" class="title">
                        <a :href="destination">@{{ location }}</a>
                    </h3>
                    <!-- Property location - End -->

                </div>
                <div class="px-2 col-auto">

                    <!-- Property browsed label - Start -->
                    <label v-if="isBrowsed" class="bg-badge m-0 badge-gray">
                        <i class="fas fa-history mr-2"></i>
                        閲覧済み
                    </label>
                    <!-- Property browsed label - END -->

                </div>
            </div>

        </div>
        <div class="content-list-body flex-grow-1 d-flex flex-column">
            <div class="row row-base mx-n2 flex-grow-1">
                <div class="px-2 col-5 col-sm-4 col-lg-5" @click="toPropertyDetail">

                    <!-- Ratiobox wrapper - Start  -->
                    <div v-if="photos.length && thumbnailImage" class="ratiobox ratio--1-1 grey-bg rounded">
                        <div class="ratiobox-innerset">

                            <!-- Property thumbnail - Start -->
                            <img :src="thumbnailImage" :alt="thumbnail.file.name" class="rounded">
                            <!-- Property thumbnail - End -->

                            <!-- Thumbnail placeholder - Start -->
                            <!--<image-placeholder v-else class="rounded" alt="No Image"></image-placeholder> -->
                            <!-- Thumbnail placeholder - End -->

                        </div>
                    </div>
                    <div class="ratiobox grey-bg rounded" v-else>
                        <ratiobox ratio="1-1">
                            <image-placeholder type alt="Empty Image"></image-placeholder>
                            <!-- <img src="{{ asset('img/backend/noimage.png') }}" alt="No Image" class="w-100 rounded"> -->
                        </ratiobox>
                    </div>
                    <!-- Ratiobox wrapper - End -->

                </div>
                <div class="px-2 col d-flex flex-column" @click="toPropertyDetail">
                    <div class="flex-grow-1">

                        <!-- Property labels - Start -->
                        <div class="list-badge h-auto row mx-n1">
                            <div v-if="hasIsReserveLabel" class="px-1 col-auto">
                                <property-label type="is_reserve" :property="property"></property-label>
                            </div>
                            <div v-if="hasNewLabel" class="px-1 col-auto">
                                <property-label type="new" :property="property"></property-label>
                            </div>
                            <div v-if="hasUpdatedLabel" class="px-1 col-auto">
                                <property-label type="updated" :property="property"></property-label>
                            </div>
                            <div v-if="hasNoConditionLabel" class="px-1 col-auto">
                                <property-label type="noCondition" :property="property"></property-label>
                            </div>
                            <div v-if="hasReinsLabel" class="px-1 col-auto">
                                <property-label type="isReins" :property="property"></property-label>
                            </div>
                        </div>
                        <!-- Property labels - End -->

                        <!-- Property price range - Start -->
                        <p class="price-ranges h-auto">
                            <display-price :min="minPrice" :max="maxPrice"></display-price>
                            <display-land-area :property="property" v-if="propertyTypeLandArea"></display-land-area>
                        </p>
                        <!-- Property price range - End -->

                        <!-- Property land-area range - Start -->
                        <div class="row mx-n1 fs-15">
                            <div class="px-1 col-auto">土地</div>
                            <div class="px-1 col">
                                <display-area :min="minArea" :max="maxArea"></display-area>
                            </div>
                        </div>
                        <!-- Property land-area range - Start -->

                        <!-- Property surface-area range - Start -->
                        <div class="row mx-n1 fs-15" v-if="property.property_types_id == newHouse || property.property_types_id == secondHouse">
                            <div class="px-1 col-auto">建物</div>
                            <div class="px-1 col">
                                <display-area :min="minSurface" :max="maxSurface"></display-area>
                            </div>
                        </div>
                        <!-- Property surface-area range - Start -->

                        <!-- Property date built - Start -->
                        <div class="row mx-n1 fs-15" v-if="property.property_types_id == newHouse || property.property_types_id == secondHouse">
                            <div class="px-1 col">
                                <span v-if="property.date_built">@{{dateBuilt}}</span>
                            </div>
                        </div>
                        <!-- Property date built - Start -->

                    </div>
                </div>

                <!-- Favorite button - Start -->
                <div class="px-2 col-12 d-flex justify-content-between align-items-end">
                    <div class="w-50 d-flex justify-content-center mt-2 pl-1">
                        <property-label v-if="property.property_types_id == land" type="justLand" :property="property"></property-label>
                        <property-label v-if="property.property_types_id == newHouse" type="newHouse" :property="property"></property-label>
                        <property-label v-if="property.property_types_id == secondHouse" type="secondHouse" :property="property"></property-label>
                    </div>
                    <div class="w-75 d-flex justify-content-end mt-2">
                        @if(Auth::guard('user')->user())
                        <button-favorite v-model="property.favorited" size="26" :property="property" :disabled="property.finished"></button-favorite>
                        @endif
                    </div>
                </div>
                <!-- Favorite button - End -->

                <div class="px-2 col-12 text-right mt-3 mb-1">
                    <a :href="propertyDetailURL" class="btn btn-property">
                        <span>詳細を見る</span>
                    </a>
                </div>
                <div class="px-2 col-12 text-right mb-1">
                    <a href="javascript:void(0)" @click="showModal" style="color: #007bff;
                    text-decoration: underline; ">
                        管理者に報告
                    </a>
                </div>
            </div>
        </div>
        <PropertyModal ref="modal" :property="property" :keyIndex="index"/>
    </div>
    <!-- Clickable card cointainer - End -->
</script>

@include('vue.components.display-price.import')
@include('vue.components.display-area.import')
@include('vue.components.property-area-group.import')

@include('frontend.vue.display-land-area.import')

@include('backend.vue.components.image-placeholder.import')
@include('backend.vue.components.ratiobox.import')

@include('frontend.vue.modal-property-card.import')

<script> @minify
    (function( $, io, document, window, undefined ){
        Vue.component( 'PropertyCard', {
            // ------------------------------------------------------------------
            template: '#generic-property-card-container',
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Props from parent element
            // ------------------------------------------------------------------
            props: {
                property: { type: Object, required: true, default: {}},
                log: { default: null },
                index: { type: Number }
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            data: function(){ return {
                unit: { price: '万円', area: '坪', meter: 'm²' },
                format: { price: '0,0', area: '0,0' },
                land: 1,
                newHouse: 2,
                secondHouse: 3,
            }},
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            computed: {
                // --------------------------------------------------------------
                // Log date
                // --------------------------------------------------------------
                accessDate: function(){return io.get( this.log, 'ja.access_date' )},
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Status
                // --------------------------------------------------------------
                status: function(){
                    let messageStatus = '';
                    if(this.property.ja.lessMonth){
                        messageStatus += '新着';
                    }
                    if(this.property.ja.updated_at != this.property.ja.created_at && this.property.ja.updatedAtLessMonth){
                        if(messageStatus.length > 0){
                            messageStatus = messageStatus + ', ' + '更新';
                        } else{
                            messageStatus = '更新';
                        }
                    }
                    if(!this.property.building_condition){
                        if(messageStatus.length > 0){
                            messageStatus = messageStatus + ', ' + '建築条件なし';
                        } else {
                            messageStatus = '建築条件なし';
                        }
                    }
                    if(this.hasReinsLabel){
                        if(messageStatus.length > 0){
                            messageStatus = messageStatus + ', ' + '非公開物件';
                        } else {
                            messageStatus = '非公開物件';
                        }
                    }
                    return messageStatus;
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Date built
                // --------------------------------------------------------------
                dateBuilt: function(){ return io.get( this.property, 'ja.date_built' )},
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Property location
                // --------------------------------------------------------------
                location: function(){ return io.get( this.property, 'location' )},
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Property photos
                // --------------------------------------------------------------
                photos: function(){ return io.get( this.property, 'photos' ) || []},
                destination: function(){ return io.get( this.property, 'url.frontend_view' )},
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Property thumbnail (Take the first available photo)
                // --------------------------------------------------------------
                thumbnail: function(){ return io.get( this.photos, '[0]' )},
                thumbnailImage: function(){ return io.get( this.thumbnail, 'file.url.image' )},
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Property minimum price range
                // --------------------------------------------------------------
                minPrice: function(){ return io.get( this.property, 'minimum_price' )},
                // --------------------------------------------------------------
                // Property maximum price range
                // --------------------------------------------------------------
                maxPrice: function(){ return io.get( this.property, 'maximum_price' )},
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Property minimum land-area range
                // --------------------------------------------------------------
                minArea: function(){ return io.get( this.property, 'minimum_land_area' )},
                // --------------------------------------------------------------
                // Property maximum land-area range
                // --------------------------------------------------------------
                maxArea: function(){ return io.get( this.property, 'maximum_land_area' )},
                // --------------------------------------------------------------
                // Property minimum surface-area range
                // --------------------------------------------------------------
                minSurface: function(){ return io.get( this.property, 'house_surface_area_minimum' )},
                // --------------------------------------------------------------
                // Property maximum surface-area range
                // --------------------------------------------------------------
                maxSurface: function(){ return io.get( this.property, 'house_surface_area_maximum' )},
                // --------------------------------------------------------------


                // --------------------------------------------------------------
                // Property labels
                // --------------------------------------------------------------
                hasNewLabel: function(){ return io.get( this.property, 'label.new' )},
                hasUpdatedLabel: function(){ return io.get( this.property, 'label.updated' )},
                hasNoConditionLabel: function(){ return io.get( this.property, 'label.noCondition' )},
                hasIsReserveLabel: function(){ return io.get( this.property, 'label.isReserve' )},
                hasReinsLabel: function(){ return io.get( this.property, 'label.isReins' )},
                // --------------------------------------------------------------
                propertyType: function(){ return io.get( this.property.property_type, 'label')},
                propertyTypeLandArea (){ return this.property.property_type.id === 1 },

                propertyDetailURL: function(){
                    return io.get( this.property, 'url.frontend_view' );
                },

                isBrowsed: function(){ return io.get( this.property, 'browsed' )},
            },
            // ------------------------------------------------------------------
            // Methods
            // ------------------------------------------------------------------
            methods: {
                // --------------------------------------------------------------
                // Redirect to property detail on click
                // --------------------------------------------------------------
                toPropertyDetail: function(){
                    var destination = io.get( this.property, 'url.frontend_view' );
                    if( destination ) window.location.href = destination;
                },
                // --------------------------------------------------------------
                showModal(){
                    var vm = this;
                    var element = vm.$refs.modal.$el;
                    $(element).modal('show');
                },
            },
        });
    }( jQuery, _, document, window ));
@endminify </script>
