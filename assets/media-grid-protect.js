jQuery( document ).ready( function( $ ) {

    // Hook into WP media frame rendering function
    var orig = wp.media.view.Attachment.prototype.render;

    wp.media.view.Attachment.prototype.render = function() {
        orig.apply( this, arguments );

        if ( this.model && this.model.get('z_protected') ) {
            this.$el.addClass('z-authorized-downloads-protected');
        }

        return this;
    };
} );