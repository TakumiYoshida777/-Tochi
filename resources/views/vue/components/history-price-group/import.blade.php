@include('vue.components.display-price.import')
<script type="text/x-template" id="generic-history-price-group-tpl">

<div>
  <!-- Search History Price - Start -->
  <div>
    <span>@lang('label.land'):</span>
    <display-price :min="minPrice" :max="maxPrice"></display-price>
  </div>
  <!-- Search History Price - End -->

  <!-- Search History House Price - Start -->
  <div>
    <span>@lang('label.newly_built'):</span>
    <display-price :min="minHousePrice" :max="maxHousePrice"></display-price>
  </div>
  <!-- Search History House Price - End -->
</div>

</script>

<script> @minify
  (function( $, io, document, window, undefined ){
    Vue.component( 'HistoryPriceGroup', {

      // Template name
      template: '#generic-history-price-group-tpl',
      
      // Aavailable search history
      props: {
        history: { required: true, default: null },
      },

      // Computed properties
      computed: {

        // Min and max land price
        minPrice: function(){ return io.get( this.history, 'minimum_price' )},
        maxPrice: function(){ return io.get( this.history, 'maximum_price' )},

        // Min and max house price
        minHousePrice: function(){ return io.get( this.history, 'house_price_minimum' )},
        maxHousePrice: function(){ return io.get( this.history, 'house_price_maximum' )},
        
      },

    });
  }( jQuery, _, document, window ));
@endminify </script>
