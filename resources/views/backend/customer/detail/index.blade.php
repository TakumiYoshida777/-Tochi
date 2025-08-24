@extends('backend._base.content_tablelike')

@section('breadcrumbs')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="{{route('admin.index')}}"> @lang('label.dashboard')</a></li>
        <li class="breadcrumb-item active">{{$customer_detail->name}} @lang('label.detail')</li>
    </ol>
@endsection

@section('content')

    <!-- Customer information - Start -->
    @relativeInclude('includes.basic-information')
    <!-- Customer information - End -->

    <!-- Customer usage histories - Start -->
    @relativeInclude('includes.usage-histories')
    <!-- Customer usage histories - End -->

    <!-- Customer search histories - Start -->
    @relativeInclude('includes.search-histories')
    <!-- Customer search histories - End -->

    <!-- Customer contact inquiries - Start -->    
	{{-- [ADT 9thDec] Hide "Inquiry(contact-us)" list on backend. Dec 13 2021 --}}	
    {{-- @relativeInclude('includes.contact-inquiries') --}}
    <!-- Customer contact inquiries - End -->

@endsection



@push('vue-scripts')

@include('vue.components.display-price.import')
@include('vue.components.display-area.import')
@include('vue.components.history-price-group.import')
@include('vue.components.history-land-group.import')
@include('vue.components.property-area-group.import')

@include('vue.components.tablelike-scroller.import')

<script> @minify
    (function( $, io, document, window, undefined ){
        router = {
        };

        store = {
        };

        mixin = {
            data: function(){
                return {
                    cust : @json( $customer_detail ),
                    cust_log : @json( $customer_log ),
                    contact : @json( $customers_contact_us ),
                    history : @json( $customer_search_histories ),
                    property_type: @json ( $property_types ),
                }
            },

            mounted: function(){
            },

            computed: {
                customer : function() {
                    return this.cust;
                },
                flag: function(){
                    if( this.customer.flag  == 1 ) {
                        return 'fas fa-flag';
                    } else {
                        return 'far fa-flag';
                    }
                },
            },

            methods: {
                flagHandle: function(customer){
                    var vm = this;
                    const url =  customer.url.change_flag;
                    var request = axios.get( url);
                    request.then( function( response ){
                        customer.flag = response.data.flag;
                        var message = '@lang('label.SUCCESS_UPDATE_MESSAGE')';
                        vm.$toasted.show( message, {
                            type: 'success'
                        });
                    });
                },
                starHandle: function(contact){
                    var vm = this;
                    const url =  contact.url.change_contact_flag;
                    var request = axios.get( url);
                    let icon = $(this).children();
                    request.then( function( response ){
                        contact.flag = response.data.flag;
                        var message = '@lang('label.SUCCESS_UPDATE_MESSAGE')';
                        vm.$toasted.show( message, {
                            type: 'success'
                        });
                    });
                }
            },

            watch: {
            }
        };
    }( jQuery, _, document, window ));
@endminify </script>
@endpush
