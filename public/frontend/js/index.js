
var $owl = $('.clo');

$owl.children().each( function( index ) {
  $(this).attr( 'data-position', index ); // NB: .attr() instead of .data()
});

$owl.owlCarousel({
  center: true,
  loop: true,
  items: 5,
});

$(document).on('click', '.owl-item>div', function() {
  // see https://owlcarousel2.github.io/OwlCarousel2/docs/api-events.html#to-owl-carousel
  var $speed = 300;  // in ms
  $owl.trigger('to.owl.carousel', [$(this).data( 'position' ), $speed] );
});
/*!
 * jQuery lightweight plugin boilerplate
 * Original author: @ajpiano
 * Further changes, comments: @addyosmani
 * Licensed under the MIT license
 */

// the semi-colon before the function invocation is a safety
// net against concatenated scripts and/or other plugins
// that are not closed properly.
;(function ( $, window, document, undefined ) {

    // undefined is used here as the undefined global
    // variable in ECMAScript 3 and is mutable (i.e. it can
    // be changed by someone else). undefined isn't really
    // being passed in so we can ensure that its value is
    // truly undefined. In ES5, undefined can no longer be
    // modified.

    // window and document are passed through as local
    // variables rather than as globals, because this (slightly)
    // quickens the resolution process and can be more
    // efficiently minified (especially when both are
    // regularly referenced in your plugin).

    // Create the defaults once
    var pluginName = "ratingStar",
        defaults = {
          initialStar: 0,
          selectedClass: 'is-selected',
          hoverClass: 'is-hover',
          afterClick: null
        };

    // The actual plugin constructor
    function Plugin( element, options ) {      
      this.$element = $(element);
        
      this.options = $.extend( {}, defaults, options) ;

      this._defaults = defaults;
      this._name = pluginName;

      this.init();
    }

    Plugin.prototype = {

        init: function() {
          var self = this;
          
          this.$starItems = this.$element.find('.c-rating-star__item');
          
          /* 1. Visualizing things on Hover - See next part for action on click */
          this.$starItems.on('mouseover', function(){
            self.onMouseOver(self, this);
          }).on('mouseout', function(){
            self.onMouseOut(self, this);
          });
          
          /* 2. Action to perform on click */
          this.$starItems.on('click', function(){
            self.onClick(self, this)
          });
        },

        onClick: function(context, jqContext) {
          var $this = $(jqContext);
          var $stars = context.$starItems;
          var onStar = parseInt($this.data('value'), 10); // The star currently selected
          
          // remove all active star
          $stars.removeClass('is-selected');

          for (i = 0; i < onStar; i++) {
            $stars.eq(i).addClass('is-selected');
          }

          var $selected = $this.parent().children('.is-selected').last();
          var ratingValue = parseInt($selected.data('value'), 10);
          
          if (context.options.afterClick) {
            context.options.afterClick(ratingValue, $selected);
          }
        },
      
        onMouseOver: function(context, jqContext) {
          // The star currently mouse on
          var currentStar = parseInt($(jqContext).data('value'), 10); 

          // all start item
          var $stars = context.$starItems;
          
          // Now highlight all the stars that's not after the current hovered star   
          for (i = 0; i <= currentStar; i++) {
            if (i < currentStar) {
              $stars.eq(i).addClass('is-hover');
            } else {
              $stars.eq(i).removeClass('is-hover');
            }
          }
          
          console.log('mouse over on: ',jqContext);
          console.log('current star: ', currentStar);
          
        },
      
        onMouseOut: function (context, jqContext) {
          for (i = 0; i <= context.$starItems.length; i++) {
            context.$starItems.eq(i).removeClass('is-hover');
          }
        }
    };

    // A really lightweight plugin wrapper around the constructor,
    // preventing against multiple instantiations
    $.fn[pluginName] = function ( options ) {
        return this.each(function () {
            if (!$.data(this, "plugin_" + pluginName)) {
                $.data(this, "plugin_" + pluginName,
                new Plugin( this, options ));
            }
        });
    };

})( jQuery, window, document );


$(document).ready(function(){
  
  $('#js-rating-star').ratingStar({
    afterClick: function (value, el) {
      $('.c-box').fadeIn(200);  
      $('.c-box__body').html("<span>" + el.attr('title') + "</span>");
    }
  }); 
  
});

jQuery(document).ready(function($) {
    $(".tab a").click(function() {
    $(".tab a").removeClass("active");
    $(this).addClass("active");
    $(".details").removeClass("show-content");
    var target = $(this).attr("target");
    $(".link" + target).addClass("show-content");
});
});

$(document).ready(function(){
	$('.your-class').slick({
		slidesToShow: 5,
		slidesToScroll: 3,
		isfinite:false,
		autoplay: true,
		autoplaySpeed:2000,
		draggable:false,
		prevArrow: '<div class="slick-prev slick-arrow3"><i class="fa fa-angle-left" aria-hidden="true"></i></div>',
		nextArrow: '<div class="slick-next slick-arrow3"><i class="fa fa-angle-right" aria-hidden="true"></i></div>'
	});
  });

   

