(function( $ ) {
  'use strict';

  // Applies Novara headline capitalisation to the post title as it is typed.
  // The rules live in the shared nm-title-style module (vendor/), which the
  // style guide site also uses, so this file holds no capitalisation logic.
  var TitleTool = {
    debounceTimer: null,
    debounceTime: 750,

    init: function() {
      var _this = this;

      if (!window.NMTitleStyle) {
        return;
      }

      _this.bind();
    },

    bind: function() {
      var _this = this;

      $('#title').on('input', function() {

        clearTimeout(_this.debounceTimer);
        _this.debounceTimer = setTimeout(function() {

          _this.enforceTitleStyle();

        }, _this.debounceTime)

      });

    },

    enforceTitleStyle: function() {
      var $title = $('#title');
      var raw = $title.val();
      var styled = window.NMTitleStyle.titleStyle(raw);

      // Leave the field alone when nothing changes, so the cursor does not jump
      if (styled && styled !== raw) {
        $title.val(styled);
      }
    },

  };

  $(window).on('load', function() {
    TitleTool.init();
  });

})( jQuery );
