@include('vue.components.display-area.import')
<script type="text/x-template" id="generic-history-land-group-tpl">

<div>
  <!-- Search History land Area - Start -->
  <div>
    <span>@lang('label.land'):</span>
    <display-area :min="minLand" :max="maxLand"></display-area>
  </div>
  <!-- Search History land Area - End -->

  <!-- Search History Surface Area - Start -->
  <div>
    <span>@lang('label.newly_built'):</span>
    <display-area :min="minSurface" :max="maxSurface"></display-area>
  </div>
  <!-- Search History Surface Area - End -->
</div>

</script>

<script> @minify
  (function( $, io, document, window, undefined ){
    Vue.component( 'HistoryLandGroup', {

      // Template name
      template: '#generic-history-land-group-tpl',
      
      // Aavailable search history
      props: {
        history: { required: true, default: null },
      },

      // Computed properties
      computed: {

        // Min and max land Area
        minLand: function(){ return io.get( this.history, 'minimum_land_area' )},
        maxLand: function(){ return io.get( this.history, 'maximum_land_area' )},

        // Min and max Surface Area
        minSurface: function(){ return io.get( this.history, 'house_surface_area_minimum' )},
        maxSurface: function(){ return io.get( this.history, 'house_surface_area_maximum' )},
        
      },

    });
  }( jQuery, _, document, window ));
@endminify </script>
