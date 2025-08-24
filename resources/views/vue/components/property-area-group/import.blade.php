
@include('vue.components.display-area.import')
<script type="text/x-template" id="generic-property-area-group-tpl">

  <!-- Land property - Start -->
  <div v-if="isLand">
    <display-area :min="minLandArea" :max="maxLandArea"></display-area>
  </div>
  <!-- Land property - End -->

  <div v-else-if="isNewHouse || isSecondHouse">
    <div>
      <span>@{{ landLabel }}:</span>
      <display-area :min="minLandArea" :max="maxLandArea"></display-area>
    </div>
    <div>
      <span>@{{ buildingLabel }}:</span>
      <display-area :min="minHouseArea" :max="maxHouseArea"></display-area>
    </div>
  </div>

</script>

<script> @minify
  (function( $, io, document, window, undefined ){
    Vue.component( 'PropertyAreaGroup', {

      // Template name
      template: '#generic-property-area-group-tpl',
      
      // Aavailable properties
      props: {
        property: { required: true, default: null },
        landLabel: { default: '@lang('label.land')' },
        buildingLabel: { default: '@lang('label.building')' },
      },

      // Computed properties
      computed: {

        // Property type ID
        propertyType: function(){
          return Number( io.get( this.property, 'property_types_id' ));
        },

        // Property types
        isLand: function(){ return 1 === this.propertyType },
        isNewHouse: function(){ return 2 === this.propertyType },
        isSecondHouse: function(){ return 3 === this.propertyType },

        // Min and max land area
        minLandArea: function(){ return io.get( this.property, 'minimum_land_area' )},
        maxLandArea: function(){ return io.get( this.property, 'maximum_land_area' )},

        // Min and max house surface area
        minHouseArea: function(){ return io.get( this.property, 'house_surface_area_minimum' )},
        maxHouseArea: function(){ return io.get( this.property, 'house_surface_area_maximum' )},
        
      },

    });
  }( jQuery, _, document, window ));
@endminify </script>
