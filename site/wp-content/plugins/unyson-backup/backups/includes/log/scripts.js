jQuery(function($){
	var inst = {
		localized: _ub_ext_backups_localized,
		$el: $('#ub-ext-backups-log'),
		onUpdating: function(){},
		onUpdate: function(data) {
			this.$el.html(data.log.html);
		},
		onUpdateFail: function() {},
		onUpdated: function() {},
		init: function(){
			ubEvents.on({
				'fw:ext:backups:status:updating': _.bind(this.onUpdating, this),
				'fw:ext:backups:status:update': _.bind(this.onUpdate, this),
				'fw:ext:backups:status:update-fail': _.bind(this.onUpdateFail, this),
				'fw:ext:backups:status:updated': _.bind(this.onUpdated, this)
			});

			this.$el.on('click', '#ub-ext-backups-log-show-button a', function() {
				inst.$el.toggleClass('show-list');
			});
		}
	};

	inst.init();
});