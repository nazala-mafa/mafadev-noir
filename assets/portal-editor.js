// Pratinjau blok portal di editor (tanpa proses build). Isinya dirender PHP.
(function (wp, blocks) {
	var el = wp.element.createElement;
	Object.keys(blocks).forEach(function (name) {
		wp.blocks.registerBlockType('mafadev/portal-' + name, {
			apiVersion: 3,
			title: blocks[name],
			category: 'theme',
			icon: 'megaphone',
			supports: { html: false, multiple: false },
			edit: function () {
				return el('div', wp.blockEditor.useBlockProps(),
					el(wp.components.Disabled, null, el(wp.serverSideRender, { block: 'mafadev/portal-' + name })));
			},
			save: function () { return null; }
		});
	});
})(window.wp, window.mafadevPortalBlocks || {});
