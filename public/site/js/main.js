!function (e) {
    "use strict";
    var t = {
        initialised: !1,
        version: 1.4,
        mobile: !1,
        menuCollapse: !1,
        isFirefox: navigator.userAgent.toLowerCase().indexOf("firefox") > -1,
        navContainerHeight: null,
        container: e(".portfolio-item-container"),
        init: function () {
            if (!this.initialised) {
                this.initialised = !0, this.checkMobile(), this.checkPlaceholder(), this.getNavContainerHeight(), this.menuHover(), this.responsiveMenu(), this.itemHoverAnimation(), this.searchInput(), this.itemSizeFix(), this.filterColorBg(), this.productZoomImage(), this.responsiveVideo(), this.priceSlider(), this.ratings(), this.collapseArrows(), this.owlCarousels(), this.flexsliders(), this.scrollTopAnimation(), this.filterScrollBar(), this.selectBox(), this.bootstrapSwitch(), this.tooltip(), this.popover(), this.progressBars(), this.prettyPhoto(), this.flickerFeed(), this.parallax(), this.twitterFeed();
                var e = this;
                "function" == typeof imagesLoaded && imagesLoaded(e.container, function () {
                    e.calculateWidth(), e.isotopeActivate(), e.isotopeFilter()
                })
            }
        },
        checkMobile: function () {
            this.mobile = !!/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
        },
        checkPlaceholder: function () {
            e.support.placeholder = "placeholder" in document.createElement("input"), !e.support.placeholder && e.fn.placeholder && e("input, textarea").placeholder()
        },
        firefoxMenuFix: function () {
            var t = (e(window).width(), e("#header")), i = t.hasClass("header6") || t.hasClass("header7"),
                o = e(".menu");
            i && this.isFirefox && o.children("li").each(function () {
                var t = e(this), i = t.children("ul"), o = t.position().left;
                i.length && i.css("left", o)
            })
        },
        getNavContainerHeight: function () {
            e(window).width() > 768 && (this.navContainerHeight = e("#main-nav-container").outerHeight())
        },
        fixNavContainerHeight: function () {
            768 >= e(window).width() && e(".fixed-wrapper").length && e(".fixed-wrapper").css("height", "auto")
        },
        stickyMenu: function () {
            var t = this, i = e(window).scrollTop(), o = e(window).width(), n = e("#header"),
                s = e("#main-nav-container"), a = (s.height(), s.offset().top), l = n.height() - t.navContainerHeight;
            i >= a && i > l && o > 768 ? (s.closest(".fixed-wrapper").length || s.wrap(function () {
                return '<div class="fixed-wrapper" style="height:' + t.navContainerHeight + 'px"></div>'
            }), s.addClass("fixed")) : s.removeClass("fixed")
        },
        menuHover: function () {
            e.fn.hoverIntent && e("ul.menu").hoverIntent({
                over: function () {
                    e(window).width() > 768 && e(this).addClass("active").children("ul, .mega-menu").fadeIn(200)
                }, out: function () {
                    e(window).width() > 768 && e(this).removeClass("active").children("ul, .mega-menu").fadeOut(75)
                }, selector: "li", timeout: 145, interval: 55
            })
        },
        responsiveMenu: function () {
            var t = e(".menu").clone(!0).removeClass("menu").addClass("responsive-nav"), i = e("#responsive-nav");
            i.append(t), i.find("li, .col-2, .col-3, .col-4, .col-5").each(function () {
                var t = e(this);
                t.hasClass("mega-menu-container") && t.removeClass("mega-menu-container"), t.has("ul, .megamenu").prepend('<span class="menu-button"></span>')
            }), e("span.menu-button").on("click", function () {
                e(this).hasClass("active") ? e(this).removeClass("active").siblings("ul, .mega-menu").slideUp("800") : e(this).addClass("active").siblings("ul, .mega-menu").slideDown("800")
            }), e("#responsive-nav-button").on("click", function () {
                var t = e(this);
                t.hasClass("active") ? e("#responsive-nav").find(".responsive-nav").slideUp(300, function () {
                    t.removeClass("active")
                }) : e("#responsive-nav").find(".responsive-nav").slideDown(300, function () {
                    t.addClass("active")
                })
            })
        },
        itemAnimationIn: function () {
            var t = e(this), i = t.find(".icon-cart-text"), o = t.width(), n = t.find(".ratings-amount"),
                s = t.find(".item-action-inner");
            220 > o && i.animate({width: "hide"}, 100, function () {
                e(this).closest(".item-add-btn").addClass("icon-cart")
            }), n.animate({width: "show"}, 300), s.css({
                visibility: "visible",
                overflow: "hidden",
                "padding-left": 10
            }).animate({width: 85}, 300)
        },
        itemAnimationOut: function () {
            var t = e(this), i = t.find(".icon-cart-text"), o = t.width(), n = t.find(".ratings-amount"),
                s = t.find(".item-action-inner");
            220 > o && i.animate({width: "show"}, 300).closest(".item-add-btn").removeClass("icon-cart"), n.animate({width: "hide"}, 300), s.animate({width: 0}, 300, function () {
                e(this).css("padding-left", 0)
            }).css({visibility: "hidden", overflow: "hidden"})
        },
        itemHoverAnimation: function () {
            e.fn.hoverIntent ? e(".item-hover").hoverIntent(this.itemAnimationIn, this.itemAnimationOut) : e(".item-hover").on("mouseover", this.itemAnimationIn).on("mouseleave", this.itemAnimationOut)
        },
        itemSizeFix: function () {
            e("#content").find(".item").each(function () {
                var t = e(this);
                t.hasClass("item-hover") || t.closest(".carousel-inner").length || (220 > t.width() ? (t.find(".icon-cart-text").fadeOut(20, function () {
                    e(this).closest(".item-add-btn").addClass("icon-cart")
                }), t.find(".ratings-container.pull-right, .item-price-container.pull-left").css({
                    float: "none",
                    display: "block",
                    width: "100%"
                }), t.find(".item-price-container.pull-left").css("margin-bottom", 10), t.find(".item-action").css("text-align", "center")) : (t.find(".icon-cart-text").fadeIn(10).closest(".item-add-btn").removeClass("icon-cart"), t.find(".ratings-container.pull-right").css({
                    float: "right",
                    width: "auto"
                }), t.find(".item-price-container.pull-left").css({
                    float: "left",
                    width: "auto",
                    "margin-bottom": 0
                }), t.find(".item-action").css("text-align", "left")))
            })
        },
        searchInput: function () {
            var t = !0;
            e("#quick-search").on("click", function (i) {
                var o = e(this).closest(".quick-search-form"), n = o.find(".form-control");
                if ("" === e.trim(n.val())) {
                    var s = o.find(":hidden.form-group"), a = o.find(".form-group ");
                    t ? s.animate({width: "show"}, 400, function () {
                        t = !1
                    }) : a.animate({width: "hide"}, 400, function () {
                        t = !0
                    }), i.preventDefault()
                }
            })
        },
        filterColorBg: function () {
            e(".filter-color-box").each(function () {
                var t = e(this), i = t.data("bgcolor");
                t.css("background-color", i)
            })
        },
        twitterFeed: function () {
            e.fn.tweet && e(".twitter_feed").length && (e(".twitter_feed").tweet({
                modpath: "./js/twitter/",
                avatar_size: "",
                count: 4,
                query: "themeforest",
                loading_text: "searching twitter...",
                join_text: "",
                template: "{join}{text}{time}"
            }), e(".twitter_feed.flexslider").flexslider({
                animation: "slide",
                selector: ".tweet_list > li",
                controlNav: !1,
                prevText: "",
                nextText: "",
                animationLoop: !0,
                smoothHeight: !0,
                slideshowSpeed: 5e3
            })), e.fn.tweet && e(".twitter_feed_widget").length && e(".twitter_feed_widget").tweet({
                modpath: "./js/twitter/",
                avatar_size: "",
                count: 1,
                query: "themeforest",
                loading_text: "searching twitter...",
                join_text: "",
                template: "{join}{text}{time}"
            })
        },
        productZoomImage: function () {
            var t = e("#product-carousel");
            e("#product-image"), e.fn.elastislide && t.elastislide({
                orientation: "vertical",
                minItems: 4
            }), e.fn.elevateZoom && (e("#product-image").elevateZoom({
                responsive: !0,
                zoomType: this.mobile || 768 > e(window).width() ? "inner" : "lens",
                borderColour: "#d0d0d0",
                cursor: "crosshair",
                borderSize: 2,
                lensSize: 180,
                lensOpacity: 1,
                lensColour: "rgba(255, 255, 255, 0.25)"
            }), e("#product-carousel").find("a").on("mouseover", function (t) {
                var i = e("#product-image").data("elevateZoom"), o = e(this).data("image"),
                    n = e(this).data("zoom-image");
                i.swaptheimage(o, n), t.preventDefault()
            }))
        },
        responsiveVideo: function () {
            e.fn.fitVids && e("body").fitVids()
        },
        priceSlider: function () {
            e.fn.noUiSlider && e("#price-range").noUiSlider({
                range: [0, 999],
                start: [0, 999],
                handles: 2,
                connect: !0,
                step: 1,
                serialization: {to: [e("#price-range-low"), e("#price-range-high")], resolution: 1}
            })
        },
        ratings: function () {
            e.each(e(".ratings-result"), function () {
                var t = e(this).closest(".ratings").width(), i = e(this).data("result");
                e(this).css("width", t / 100 * i)
            })
        },
        collapseArrows: function () {
            e(".panel-title").on("click", function () {
                var t = e(this);
                e(t.find("a").attr("href")).on("shown.bs.collapse", function () {
                    t.find(".icon-box").html("&plus;")
                }).on("hidden.bs.collapse", function () {
                    t.find(".icon-box").html("&minus;")
                })
            }), e(".accordion-btn").on("click", function () {
                var t = e(this);
                e(t.data("target")).on("shown.bs.collapse", function () {
                    t.addClass("opened")
                }).on("hidden.bs.collapse", function () {
                    t.hasClass("opened") && t.removeClass("opened")
                })
            })
        },
        checkSupport: function (e, t) {
            return !!e.length && !!t
        },
        owlCarousels: function () {
            var t = e("div.brand-slider.owl-carousel");
            this.checkSupport(t, e.fn.owlCarousel) && t.owlCarousel({
                items: 6,
                itemsDesktop: [1199, 5],
                itemsDesktopSmall: [979, 4],
                itemsTablet: [768, 2],
                itemsMobile: [479, 1],
                slideSpeed: 600,
                autoPlay: 1e4,
                stopOnHover: !0,
                navigation: !1,
                pagination: !1,
                responsive: !0,
                autoHeight: !0
            }).data("navigationBtns", ["#brand-slider-prev", "#brand-slider-next"]);
            var i = e(".latest-items-slider.owl-carousel");
            this.checkSupport(i, e.fn.owlCarousel) && i.owlCarousel({
                items: 4,
                itemsDesktop: [1199, 4],
                itemsDesktopSmall: [979, 3],
                itemsTablet: [768, 2],
                itemsMobile: [479, 1],
                slideSpeed: 400,
                autoPlay: 8e3,
                stopOnHover: !0,
                navigation: !1,
                pagination: !1,
                responsive: !0,
                mouseDrag: !1,
                autoHeight: !0
            }).data("navigationBtns", ["#latest-items-slider-prev", "#latest-items-slider-next"]);
            var o = e(".bestseller-items-slider.owl-carousel");
            this.checkSupport(o, e.fn.owlCarousel) && o.owlCarousel({
                items: 4,
                itemsDesktop: [1199, 4],
                itemsDesktopSmall: [979, 3],
                itemsTablet: [768, 2],
                itemsMobile: [479, 1],
                slideSpeed: 400,
                autoPlay: 8e3,
                stopOnHover: !0,
                navigation: !1,
                pagination: !1,
                responsive: !0,
                mouseDrag: !1,
                autoHeight: !0
            }).data("navigationBtns", ["#bestseller-items-slider-prev", "#bestseller-items-slider-next"]);
            var n = e(".latestnews-slider.owl-carousel");
            this.checkSupport(n, e.fn.owlCarousel) && n.owlCarousel({
                items: 3,
                itemsDesktop: [1199, 3],
                itemsDesktopSmall: [979, 3],
                itemsTablet: [768, 2],
                itemsMobile: [479, 1],
                slideSpeed: 860,
                autoPlay: 7500,
                stopOnHover: !0,
                navigation: !1,
                pagination: !1,
                responsive: !0,
                autoHeight: !0
            }).data("navigationBtns", ["#latestnews-slider-prev", "#latestnews-slider-next"]);
            var s = e(".purchased-items-slider.owl-carousel");
            this.checkSupport(s, e.fn.owlCarousel) && s.owlCarousel({
                items: 4,
                itemsDesktop: [1199, 4],
                itemsDesktopSmall: [979, 3],
                itemsTablet: [768, 2],
                itemsMobile: [479, 1],
                slideSpeed: 400,
                autoPlay: 8e3,
                stopOnHover: !0,
                navigation: !1,
                pagination: !1,
                responsive: !0,
                mouseDrag: !1,
                autoHeight: !0
            }).data("navigationBtns", ["#purchased-items-slider-prev", "#purchased-items-slider-next"]);
            var a = e(".similiar-items-slider.owl-carousel");
            this.checkSupport(a, e.fn.owlCarousel) && a.owlCarousel({
                items: 4,
                itemsDesktop: [1199, 4],
                itemsDesktopSmall: [979, 3],
                itemsTablet: [768, 2],
                itemsMobile: [479, 1],
                slideSpeed: 400,
                autoPlay: 8e3,
                stopOnHover: !0,
                navigation: !1,
                pagination: !1,
                responsive: !0,
                mouseDrag: !1,
                autoHeight: !0
            }).data("navigationBtns", ["#similiar-items-slider-prev", "#similiar-items-slider-next"]);
            var l = e(".related-portfolio.owl-carousel");
            this.checkSupport(l, e.fn.owlCarousel) && l.owlCarousel({
                items: 4,
                itemsDesktop: [1199, 4],
                itemsDesktopSmall: [979, 3],
                itemsTablet: [768, 2],
                itemsMobile: [479, 1],
                slideSpeed: 400,
                autoPlay: 8e3,
                stopOnHover: !0,
                navigation: !1,
                pagination: !1,
                responsive: !0,
                mouseDrag: !1,
                autoHeight: !0
            }).data("navigationBtns", ["#related-slider-prev", "#related-slider-next"]), this.checkSupport(e(".owl-carousel"), e.fn.owlCarousel) && e(".owl-carousel").each(function () {
                var t, i, o = e(this), n = o.data("owlCarousel"), s = o.data("navigationBtns");
                if (void 0 !== n && void 0 !== s) {
                    for (var a in s) -1 == s[a].indexOf("next") ? t = e(s[a]) : i = e(s[a]);
                    t.on("click touchstart", function (e) {
                        n.prev(), e.preventDefault()
                    }), i.on("click touchstart", function (e) {
                        n.next(), e.preventDefault()
                    })
                }
            })
        },
        flexsliders: function () {
            e.fn.flexslider && (e(".category-image-slider.flexslider").flexslider({
                animation: "slide",
                animationLoop: !0,
                prevText: "",
                nextText: "",
                controlNav: !1,
                smoothHeight: !0,
                slideshowSpeed: 6500
            }), e(".latest-posts-slider.flexslider").flexslider({
                animation: "slide",
                selector: ".latest-posts-list > li",
                prevText: "",
                nextText: "",
                controlNav: !1,
                smoothHeight: !0,
                slideshowSpeed: 6e3
            }), e(".recent-posts-slider.flexslider").flexslider({
                animation: "slide",
                selector: ".recent-posts-list > li",
                prevText: "",
                nextText: "",
                controlNav: !1,
                smoothHeight: !0,
                slideshowSpeed: 5500
            }), e(".testimonials-slider.flexslider").flexslider({
                animation: "fade",
                selector: ".testimonials-list > li",
                prevText: "",
                nextText: "",
                controlNav: !1,
                slideshowSpeed: 4800
            }), e(".featured-slider.flexslider").flexslider({
                animation: "slide",
                selector: ".featured-list > li",
                controlNav: !1,
                prevText: "",
                nextText: "",
                smoothHeight: !0,
                slideshowSpeed: 7e3
            }), e(".related-slider.flexslider").flexslider({
                animation: "slide",
                selector: ".related-list > li",
                controlNav: !1,
                prevText: "",
                nextText: "",
                smoothHeight: !0,
                slideshowSpeed: 7e3
            }), e(".banner-slider.flexslider").flexslider({
                animation: "fade",
                selector: ".banner-slider-list > li",
                directionNav: !1,
                controlNav: !0,
                prevText: "",
                nextText: "",
                slideshowSpeed: 6500
            }), e(".about-us-testimonials.flexslider").flexslider({
                animation: "slide",
                controlNav: !0,
                directionNav: !1,
                animationLoop: !0,
                smoothHeight: !0,
                slideshowSpeed: 6e3
            }), e(".single-portfolio-slider.flexslider").flexslider({
                animation: "slide",
                controlNav: !1,
                directionNav: !0,
                animationLoop: !0,
                smoothHeight: !0,
                slideshowSpeed: 6e3
            }), e(".footer-popular-slider.flexslider").flexslider({
                animation: "slide",
                controlNav: !1,
                prevText: "",
                nextText: "",
                smoothHeight: !0,
                slideshowSpeed: 8e3
            }), e(".footer-featured-slider.flexslider").flexslider({
                animation: "slide",
                controlNav: !1,
                prevText: "",
                nextText: "",
                smoothHeight: !0,
                slideshowSpeed: 1e4
            }), e(".footer-specials-slider.flexslider").flexslider({
                animation: "slide",
                controlNav: !1,
                prevText: "",
                nextText: "",
                smoothHeight: !0,
                slideshowSpeed: 9e3
            }))
        },
        scrollTopBtnAppear: function () {
            var t = e(window).scrollTop(), i = e("#scroll-top");
            t >= 300 ? i.addClass("fixed") : i.removeClass("fixed")
        },
        scrollTopAnimation: function () {
            e("#scroll-top").on("click", function (t) {
                e("html, body").animate({scrollTop: 0}, 1200), t.preventDefault()
            })
        },
        filterScrollBar: function () {
            var t = e(".category-filter-list.jscrollpane"), i = function (e) {
                e.height() > 300 && (e.css("height", 300), e.jScrollPane({showArrows: !1}))
            };
            e.each(t, function () {
                i(e(this))
            }), e("#category-filter").find(".collapse").on("shown.bs.collapse", function () {
                i(e(this).find(".category-filter-list.jscrollpane"))
            })
        },
        fixfilterScrollBar: function () {
            e(".category-filter-list.jscrollpane").each(function () {
                var t, i = e(this).data("jsp");
                t || (t = setTimeout(function () {
                    i && i.reinitialise(), t = null
                }, 50))
            })
        },
        selectBox: function () {
            e.fn.selectbox && e(".selectbox").selectbox({
                effect: "fade", onChange: function () {
                }
            })
        },
        bootstrapSwitch: function () {
            e.fn.bootstrapSwitch && e(".switch").bootstrapSwitch()
        },
        tooltip: function () {
            e.fn.tooltip && e(".add-tooltip").tooltip()
        },
        popover: function () {
            e.fn.popover && e(".add-popover").popover({trigger: "focus"})
        },
        progressBars: function () {
            e.fn.appear ? (e(".progress-animate").appear(), e(".progress-animate").on("appear", function () {
                var t = e(this), i = e(this).data("width"), o = t.find(".progress-text");
                t.css({width: i + "%"}, 400), o.fadeIn(500)
            })) : e(".progress-animate").each(function () {
                var t = e(this), i = e(this).data("width"), o = t.find(".progress-text");
                t.css({width: i + "%"}, 400), o.fadeIn(500)
            })
        },
        scrollAnimations: function () {
            "function" == typeof WOW && new WOW({boxClass: "wow", animateClass: "animated", offset: 0}).init()
        },
        prettyPhoto: function () {
            e.fn.prettyPhoto && e("a[data-rel^='prettyPhoto']").prettyPhoto({
                hook: "data-rel",
                animation_speed: "fast",
                slideshow: 6e3,
                autoplay_slideshow: !0,
                show_title: !1,
                deeplinking: !1,
                social_tools: "",
                overlay_gallery: !0,
                theme: "light_square"
            })
        },
        tabMenuHeight: function (t) {
            var i = e(".tab-container.left, .tab-container.right"), o = i.find(".tab-pane.active").outerHeight(),
                n = i.find(".nav-tabs");
            o > t ? (n.css("height", o), n.find("li:last-child").find("a").css("border-bottom-color", "#dcdcdc")) : (n.css("height", t), n.find("li:last-child").find("a").css("border-bottom-color", "transparent"))
        },
        flickerFeed: function () {
            e.fn.jflickrfeed && e("ul.flickr-feed-list").jflickrfeed({
                limit: 6,
                qstrings: {id: "52617155@N08"},
                itemTemplate: '<li><a data-rel="prettyPhoto[gallery-flickr]" href="{{image}}" title="{{title}}"><img src="{{image_s}}" alt="{{title}}" /></a></li>'
            }, function () {
                e.fn.prettyPhoto && e("a[data-rel^='prettyPhoto']").prettyPhoto({
                    hook: "data-rel",
                    animation_speed: "fast",
                    slideshow: 6e3,
                    autoplay_slideshow: !0,
                    show_title: !1,
                    deeplinking: !1,
                    social_tools: "",
                    overlay_gallery: !0,
                    theme: "light_square"
                })
            })
        },
        parallax: function () {
            !t.mobile && e.fn.parallax && (e("#page-header").addClass("parallax").parallax("50%", .4), e("#testimonials-section").addClass("parallax").parallax("50%", .4))
        },
        calculateWidth: function () {
            var t, i = e(window).width(), o = this.container.width(), n = this.container.data("maxcolumn");
            t = i > 1170 ? n || 5 : i > 960 ? n || 4 : i > 768 ? 3 : i > 540 ? 2 : 1;
            var s = this.container.find(".portfolio-item");
            t >= 4 && s.hasClass("wide") ? (this.container.find(".wide").css("width", 2 * Math.floor(o / t)), s.not(".wide").css("width", Math.floor(o / t))) : s.css("width", Math.floor(o / t))
        },
        isotopeActivate: function () {
            if (e.fn.isotope) {
                var t = this.container, i = t.data("layoutmode");
                t.isotope({itemSelector: ".portfolio-item", layoutMode: i || "masonry"}).data("isotope")
            }
        },
        isotopeReinit: function () {
            e.fn.isotope && (this.container.isotope("destroy"), this.isotopeActivate())
        },
        isotopeFilter: function () {
            var t = this, i = e("#portfolio-filter");
            i.find("a").on("click", function (o) {
                var n = e(this), s = n.attr("data-filter");
                i.find(".active").removeClass("active"), t.container.isotope({filter: s}), n.addClass("active"), o.preventDefault()
            })
        }
    };
    t.init(), e(window).on("load", function () {
        t.scrollAnimations()
    }), e(window).on("scroll", function () {
        t.scrollTopBtnAppear(), t.stickyMenu()
    }), e.event.special.debouncedresize ? e(window).on("debouncedresize", function () {
        t.fixfilterScrollBar(), t.stickyMenu(), t.fixNavContainerHeight(), t.calculateWidth(), t.isotopeReinit(), t.firefoxMenuFix(), t.itemSizeFix()
    }) : e(window).on("resize", function () {
        t.fixfilterScrollBar(), t.stickyMenu(), t.fixNavContainerHeight(), t.calculateWidth(), t.isotopeReinit(), t.firefoxMenuFix(), t.itemSizeFix()
    }), e(window).on("resize load", function () {
        var i = e(window).width(), o = e(".tab-container.left, .tab-container.right").find("ul.nav-tabs").outerHeight();
        i > 767 && (t.tabMenuHeight(o), e(".tab-container").find("ul.nav-tabs").find("a").on("shown.bs.tab", function () {
            t.tabMenuHeight(o)
        }))
    })
}(jQuery), document.getElementById("map") && google.maps.event.addDomListener(window, "load", function e() {
    var t = new google.maps.LatLng(51.520068, -.156299), i = {
        center: t,
        zoom: 15,
        scrollwheel: !1,
        mapTypeId: google.maps.MapTypeId.ROADMAP,
        styles: [{
            elementType: "geometry",
            stylers: [{hue: "#000"}, {weight: 1}, {saturation: -200}, {gamma: .7}, {visibility: "on"}]
        }]
    }, o = new google.maps.Map(document.getElementById("map"), i);
    new google.maps.Marker({
        position: t,
        map: o,
        icon: "images/pin.png",
        animation: google.maps.Animation.DROP,
        title: "KIAN"
    })
}), function (e) {
    "function" == typeof define && define.amd ? define(["jquery"], e) : e(jQuery)
}(function (e) {
    function t(e) {
        return s.raw ? e : encodeURIComponent(e)
    }

    function i(e) {
        return s.raw ? e : decodeURIComponent(e)
    }

    function o(t, i) {
        var o = s.raw ? t : function e(t) {
            0 === t.indexOf('"') && (t = t.slice(1, -1).replace(/\\"/g, '"').replace(/\\\\/g, "\\"));
            try {
                return t = decodeURIComponent(t.replace(n, " ")), s.json ? JSON.parse(t) : t
            } catch (i) {
            }
        }(t);
        return e.isFunction(i) ? i(o) : o
    }

    var n = /\+/g, s = e.cookie = function (n, a, l) {
        if (void 0 !== a && !e.isFunction(a)) {
            if ("number" == typeof(l = e.extend({}, s.defaults, l)).expires) {
                var r, c = l.expires, d = l.expires = new Date;
                d.setTime(+d + 864e5 * c)
            }
            return document.cookie = [t(n), "=", (r = a, t(s.json ? JSON.stringify(r) : String(r))), l.expires ? "; expires=" + l.expires.toUTCString() : "", l.path ? "; path=" + l.path : "", l.domain ? "; domain=" + l.domain : "", l.secure ? "; secure" : ""].join("")
        }
        for (var h = n ? void 0 : {}, p = document.cookie ? document.cookie.split("; ") : [], f = 0, u = p.length; u > f; f++) {
            var m = p[f].split("="), v = i(m.shift()), g = m.join("=");
            if (n && n === v) {
                h = o(g, a);
                break
            }
            n || void 0 === (g = o(g)) || (h[v] = g)
        }
        return h
    };
    s.defaults = {}, e.removeCookie = function (t, i) {
        return void 0 !== e.cookie(t) && (e.cookie(t, "", e.extend({}, i, {expires: -1})), !e.cookie(t))
    }
});