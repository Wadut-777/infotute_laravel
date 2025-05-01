/*!
* Nestable jQuery Plugin - Copyright (c) 2012 David Bushell - http://dbushell.com/
* Dual-licensed under the BSD or MIT licenses
*/
(function($, window, document, undefined)
{
    var hasTouch = 'ontouchstart' in window;

    /**
     * Detect CSS pointer-events property
     * events are normally disabled on the dragging element to avoid conflicts
     * https://github.com/ausi/Feature-detection-technique-for-pointer-events/blob/master/modernizr-pointerevents.js
     */
    var hasPointerEvents = (function()
    {
        var el    = document.createElement('div'),
            docEl = document.documentElement;
        if (!('pointerEvents' in el.style)) {
            return false;
        }
        el.style.pointerEvents = 'auto';
        el.style.pointerEvents = 'x';
        docEl.appendChild(el);
        var supports = window.getComputedStyle && window.getComputedStyle(el, '').pointerEvents === 'auto';
        docEl.removeChild(el);
        return !!supports;
    })();

    var eStart  = hasTouch ? 'touchstart'  : 'mousedown',
        eMove   = hasTouch ? 'touchmove'   : 'mousemove',
        eEnd    = hasTouch ? 'touchend'    : 'mouseup';
    eCancel = hasTouch ? 'touchcancel' : 'mouseup';

    var defaults = {
        listNodeName    : 'ol',
        itemNodeName    : 'li',
        rootClass       : 'dd',
        listClass       : 'dd-list',
        itemClass       : 'dd-item',

        handleClass     : 'dd-handle',
        collapsedClass  : 'dd-collapsed',
        placeClass      : 'dd-placeholder',

        emptyClass      : 'dd-empty',
        expandBtnHTML   : '<button data-action="expand" type="button">Expand</button>',
        collapseBtnHTML : '<button data-action="collapse" type="button">Collapse</button>',
        group           : 0,
        maxDepth        : 5,
        threshold       : 20
    };

    function Plugin(element, options)
    {
        this.w  = $(window);
        this.el = $(element);
        this.options = $.extend({}, defaults, options);
        this.init();
    }

    Plugin.prototype = {

        init: function()
        {
            var list = this;

            list.reset();

            list.el.data('nestable-group', this.options.group);

            list.placeEl = $('<div class="' + list.options.placeClass + '"/>');

            $.each(this.el.find(list.options.itemNodeName), function(k, el) {
                list.setParent($(el));
            });

            list.el.on('click', 'button', function(e) {
                if (list.dragEl || (!hasTouch && e.button !== 0)) {
                    return;
                }
                var target = $(e.currentTarget),
                    action = target.data('action'),
                    item   = target.parent(list.options.itemNodeName);
                if (action === 'collapse') {
                    list.collapseItem(item);
                }
                if (action === 'expand') {
                    list.expandItem(item);
                }
            });

            if (hasTouch) {
                list.el[0].addEventListener(eStart, onStartEvent, false);
                window.addEventListener(eMove, onMoveEvent, false);
                window.addEventListener(eEnd, onEndEvent, false);
                window.addEventListener(eCancel, onEndEvent, false);
            } else {
                list.el.on(eStart, onStartEvent);
                list.w.on(eMove, onMoveEvent);
                list.w.on(eEnd, onEndEvent);
            }

        },

        serialize: function()
        {
            var data,
                depth = 0,
                list  = this;
            step  = function(level, depth)
            {
                var array = [ ],
                    items = level.children(list.options.itemNodeName);
                items.each(function()
                {
                    var li   = $(this),
                        item = $.extend({}, li.data()),
                        sub  = li.children(list.options.listNodeName);
                    if (sub.length) {
                        item.children = step(sub, depth + 1);
                    }
                    array.push(item);
                });
                return array;
            };
            data = step(list.el.find(list.options.listNodeName).first(), depth);
            return data;
        },

        serialise: function()
        {
            return this.serialize();
        },

        reset: function()
        {
            this.mouse = {
                offsetX   : 0,
                offsetY   : 0,
                startX    : 0,
                startY    : 0,
                lastX     : 0,
                lastY     : 0,
                nowX      : 0,
                nowY      : 0,
                distX     : 0,
                distY     : 0,
                dirAx     : 0,
                dirX      : 0,
                dirY      : 0,
                lastDirX  : 0,
                lastDirY  : 0,
                distAxX   : 0,
                distAxY   : 0
            };

        },

        expandItem: function(li)
        {
            li.removeClass(this.options.collapsedClass);
            li.children('[data-action="expand"]').hide();
            li.children('[data-action="collapse"]').show();
            li.children(this.options.listNodeName).show();
        },

        collapseItem: function(li)
        {
            var lists = li.children(this.options.listNodeName);
            if (lists.length) {
                li.addClass(this.options.collapsedClass);
                li.children('[data-action="collapse"]').hide();
                li.children('[data-action="expand"]').show();
                li.children(this.options.listNodeName).hide();
            }
        },

        expandAll: function()
        {
            var list = this;
            list.el.find(list.options.itemNodeName).each(function() {
                list.expandItem($(this));
            });
        },

        collapseAll: function()
        {
            var list = this;
            list.el.find(list.options.itemNodeName).each(function() {
                list.collapseItem($(this));
            });
        },

        setParent: function(li)
        {
            if (li.children(this.options.listNodeName).length) {
                li.prepend($(this.options.expandBtnHTML));
                li.prepend($(this.options.collapseBtnHTML));
            }
            li.children('[data-action="collapse"]').hide();
        },

        unsetParent: function(li)
        {
            li.removeClass(this.options.collapsedClass);
            li.children('[data-action]').remove();
            li.children(this.options.listNodeName).remove();
        },


    };

    $.fn.nestable = function(params)
    {
        var lists  = this,
            retval = this;

        lists.each(function()
        {
            var plugin = $(this).data("nestable");

            if (!plugin) {
                $(this).data("nestable", new Plugin(this, params));
                $(this).data("nestable-id", new Date().getTime());
            } else {
                if (typeof params === 'string' && typeof plugin[params] === 'function') {
                    retval = plugin[params]();
                }
            }
        });

        return retval || lists;
    };

})(window.jQuery || window.Zepto, window, document);



//[Javascript]
$(function () {
    "use strict";

    // Nestable

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable').data('output', $('#nestable-output')));
        $('#nestable-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable2').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable2').data('output', $('#nestable2-output')));
        $('#nestable2-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable2-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable3').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable3').data('output', $('#nestable3-output')));
        $('#nestable3-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable3-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable4').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable4').data('output', $('#nestable4-output')));
        $('#nestable4-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable4-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable5').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable5').data('output', $('#nestable5-output')));
        $('#nestable5-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable5-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable6').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable6').data('output', $('#nestable6-output')));
        $('#nestable6-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable6-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable8').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable8').data('output', $('#nestable8-output')));
        $('#nestable8-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable8-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable9').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable9').data('output', $('#nestable9-output')));
        $('#nestable9-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable9-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable10').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable10').data('output', $('#nestable10-output')));
        $('#nestable10-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable10-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable11').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable11').data('output', $('#nestable11-output')));
        $('#nestable11-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable11-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable12').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable12').data('output', $('#nestable12-output')));
        $('#nestable12-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable12-menu').nestable();
    });

    $(document).ready(function () {
        // Nestable
        var updateOutput = function (e) {
            var list = e.length ? e : $(e.target)
                , output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
            }
            else {
                output.val('JSON browser support required for this demo.');
            }
        };
        $('#nestable13').nestable({
            group: 1
        }).on('change', updateOutput);

        updateOutput($('#nestable13').data('output', $('#nestable13-output')));
        $('#nestable13-menu').on('click', function (e) {
            var target = $(e.target)
                , action = target.data('action');
            if (action === 'expand-all') {
                $('.dd').nestable('expandAll');
            }
            if (action === 'collapse-all') {
                $('.dd').nestable('collapseAll');
            }
        });
        $('#nestable13-menu').nestable();
    });

}); // End of use strict

