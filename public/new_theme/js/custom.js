(function () {
    "use strict";

    AOS.init({
        duration: 800,
        easing: "slide",
        once: true,
    });

    var preloader = function () {
        var loader = document.querySelector(".loader");
        var overlay = document.getElementById("overlayer");

        function fadeOut(el) {
            el.style.opacity = 1;
            (function fade() {
                if ((el.style.opacity -= 0.1) < 0) {
                    el.style.display = "none";
                } else {
                    requestAnimationFrame(fade);
                }
            })();
        }

        setTimeout(function () {
            fadeOut(loader);
            fadeOut(overlay);
        }, 200);
    };
    preloader();

    // Hero Slider
    if (document.querySelector(".hero-slide")) {
        tns({
            container: ".hero-slide",
            items: 1,
            autoplay: true,
            controls: false,
            nav: false,
            autoplayButtonOutput: false,
        });
    }

    // Image Property Slider
    if (document.querySelector(".img-property-slide")) {
        tns({
            container: ".img-property-slide",
            items: 1,
            autoplay: true,
            controls: false,
            nav: true,
            autoplayButtonOutput: false,
        });
    }

    // Property Slider - 2 items on mobile, 3 on desktop
    if (document.querySelector(".property-slider")) {
        tns({
            container: ".property-slider",
            items: 2,
            gutter: 20,
            autoplay: true,
            loop: true,
            controls: true,
            controlsContainer: "#property-nav",
            nav: false,
            autoplayButtonOutput: false,
            center: false,
            edgePadding: 0,
            responsive: {
                768: { items: 2, center: false, edgePadding: 0 },
                992: { items: 3 },
            },
        });
    }

    // Testimonial Slider - 2 items on mobile, 3 on desktop
    if (document.querySelector(".testimonial-slider")) {
        tns({
            container: ".testimonial-slider",
            items: 2,
            gutter: 30,
            autoplay: true,
            controls: true,
            controlsContainer: "#testimonial-nav",
            nav: false,
            autoplayButtonOutput: false,
            center: false,
            edgePadding: 0,
            responsive: {
                768: { items: 2, center: false, edgePadding: 0 },
                992: { items: 3 },
            },
        });
    }
})();

// -----my
function toggleContent(hideId, showId) {
    document.getElementById(hideId).style.display = "none";
    document.getElementById(showId).style.display = "block";
}

// Custom js

$(document).ready(function () {
    $("#propertyTabs .nav-link").click(function () {
        var tab = $(this).data("tab");

        // active tab class
        $("#propertyTabs .nav-link").removeClass("active");
        $(this).addClass("active");

        // fade effect
        $(".tab-pane").fadeOut(0, function () {
            $(".tab-" + tab).fadeIn(0);
        });
    });

    $(".budget-dropdown .tab").click(function () {
        // Switch active tab
        $(".budget-dropdown .tab").removeClass("active");
        $(this).addClass("active");

        // Show correct content
        const target = $(this).data("target");
        $(".budget-dropdown .content").removeClass("active");
        $(target).addClass("active");
    });

    // Gallery modal open logic
    $(document).on("click", ".open-gallery-modal", function () {
        var propertyId = $(this).data("property-id");
        var modalId = "#galleryModal" + propertyId;
        $(modalId).modal("show");
    });
});

$(document).ready(function () {
    function showTabContent() {
        const activeTab = $(".mb-search__tab__item.active")
            .text()
            .trim()
            .toLowerCase();

        if (activeTab === "buy") {
            $(".desk-search-buy").show();
            $(
                ".desk-search-pg, .desk-search-plot, .desk-search-commercial, .desk-search-rent",
            ).hide();
        } else if (activeTab === "pg") {
            $(".desk-search-pg").show();
            $(
                ".desk-search-buy, .desk-search-plot, .desk-search-commercial, .desk-search-rent",
            ).hide();
        } else if (activeTab === "plot") {
            $(".desk-search-plot").show();
            $(
                ".desk-search-buy, .desk-search-pg, .desk-search-commercial, .desk-search-rent",
            ).hide();
        } else if (activeTab === "commercial") {
            $(".desk-search-commercial").show();
            $(
                ".desk-search-buy, .desk-search-pg, .desk-search-plot, .desk-search-rent",
            ).hide();
        } else if (activeTab === "rent") {
            $(".desk-search-rent").show();
            $(
                ".desk-search-buy, .desk-search-pg, .desk-search-plot, .desk-search-commercial",
            ).hide();
        } else {
            // Hide all if none match
            $(
                ".desk-search-buy, .desk-search-pg, .desk-search-plot, .desk-search-commercial, .desk-search-rent",
            ).hide();
        }
    }

    // Initial call on page load
    showTabContent();

    // On tab click
    $(".mb-search__tab__item").click(function () {
        $(".mb-search__tab__item").removeClass("active");
        $(this).addClass("active");

        showTabContent();
    });
});

// Vanilla JS tab functionality
const projectTabs = document.querySelectorAll("#newProjectsTabs .nav-link");
const tabPanes = document.querySelectorAll("#newProjectsContent .tab-pane");

projectTabs.forEach((tab) => {
    tab.addEventListener("click", () => {
        // Remove active class from all tabs
        projectTabs.forEach((t) => t.classList.remove("active"));
        // Hide all panes
        tabPanes.forEach((pane) => (pane.style.display = "none"));

        // Activate current tab
        tab.classList.add("active");
        const targetPane = document.querySelector(
            `.${tab.getAttribute("data-tab")}`,
        );
        if (targetPane) targetPane.style.display = "block";
    });
});

$("#openModal").click(function () {
    $("#myModal").removeClass("out").addClass("active");
    $("body").addClass("modal-active");

    // Init any sugge-wrappers inside the modal
    $("#myModal .sugge-wrapper").each(function () {
        initSuggeWrapper($(this));
    });
});
// Close when clicking background
$("#myModal").click(function (e) {
    if ($(e.target).is("#myModal")) {
        $(this).addClass("out");
        $("body").removeClass("modal-active");
    }
});

// Close when clicking ×
$(".cust-close-modal").click(function () {
    $("#myModal").addClass("out");
    $("body").removeClass("modal-active");
});

// Reset after animation ends
$("#myModal").on("animationend webkitAnimationEnd", function () {
    if ($(this).hasClass("out")) {
        $(this).removeClass("active out");
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("myModal");
    const openBtn = document.getElementById("openModal");

    if (!modal || !openBtn) {
        return; // stop JS if modal not present
    }

    const closeBtn = modal.querySelector(".cust-close-modal");

    // Open modal
    openBtn.addEventListener("click", function () {
        modal.style.display = "block";
    });

    // Close modal on X
    if (closeBtn) {
        closeBtn.addEventListener("click", function () {
            modal.style.display = "none";
        });
    }

    // Close modal on outside click
    window.addEventListener("click", function (e) {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    });
});

$(function () {
    function toggleWhatsapp() {
        if ($('input[name="radio"]:checked').val() === "buyer") {
            $(".buyer_cta").stop().slideDown(300);
        } else {
            $(".buyer_cta").stop().slideUp(300);
        }
    }
    toggleWhatsapp();
    $('input[name="radio"]').on("change", toggleWhatsapp);

    // --- Budget select Min/Max display update ---
    $(document).on("change", ".filter-budget__select", function () {
        var selectedText = $(this).find("option:selected").text();
        // Find the corresponding display div (next sibling with class filter-budget__fieldset__input)
        var $inputDiv = $(this).siblings(".filter-budget__fieldset__input");
        if ($inputDiv.length) {
            $inputDiv.text(selectedText);
        }
    });

    $(".toggle-password").on("click", function () {
        const $icon = $(this),
            $input = $($icon.data("target"));
        const show = $input.attr("type") === "password";
        $input.attr("type", show ? "text" : "password");
        $icon
            .toggleClass("la-eye la-eye-slash")
            .attr("title", show ? "Hide password" : "Show password");
    });
});

// For property list page start
$(function () {
    // =========================
    // Filter component toggle
    // =========================
    $(".filter-component-title").on("click", function (e) {
        e.stopPropagation();

        var parent = $(this).closest(".filter-component");

        $(".filter-component")
            .not(parent)
            .removeClass("active")
            .find(".filter-component-drop-down")
            .hide();

        parent
            .toggleClass("active")
            .find(".filter-component-drop-down")
            .toggle();
    });

    // Prevent filter dropdown from closing when clicking inside
    $(".filter-component-drop-down").on("click", function (e) {
        e.stopPropagation();
    });

    // =========================
    // Separate card summary toggle
    // =========================
    $(".seprate-card-summary-action").on("click", function () {
        $(this).closest(".seprate-card-summary").toggleClass("open");
    });

    $(".property-list-tab").on("change", function () {
        if (this.value === "top_agents") {
            window.location.assign(this.dataset.url);
            return;
        }

        var url = new URL(window.location.href);
        url.searchParams.set("listing_tab", this.value);
        url.searchParams.delete("page");
        window.location.assign(url.toString());
    });

    // =========================
    // Tabs sortby dropdown
    // =========================
    $(".seprate-tabs-sortby--title").on("click", function (e) {
        e.stopPropagation();
        $(".seprate-tabs-sortby-dd").toggle();
    });

    // Prevent sort dropdown from closing when clicking inside
    $(".seprate-tabs-sortby-dd").on("click", function (e) {
        e.stopPropagation();
    });

    // =========================
    // Close dropdowns when clicking outside
    // =========================
    $(document).on("click", function () {
        $(".filter-component")
            .removeClass("active")
            .find(".filter-component-drop-down")
            .hide();

        $(".seprate-tabs-sortby-dd").hide();
    });

    // =========================
    // Separate card description toggle
    // =========================
    $(".seprate-card--desc--text span")
        .addClass("toggle-btn")
        .on("click", function () {
            var parent = $(this).closest(".seprate-card--desc--text");
            parent.toggleClass("open");

            $(this).text(parent.hasClass("open") ? "show less" : "show more");
        });
});

document
    .querySelectorAll(".filter-common-component-row input")
    .forEach(function (input) {
        input.addEventListener("change", function () {
            const parent = this.closest(".filter-common-component-row");

            if (this.type === "radio") {
                // Remove class from all radios in the group
                parent.querySelectorAll("label").forEach((lbl) => {
                    lbl.classList.remove("label-is-std");
                });
            }

            const label = this.closest("label");

            if (this.checked) {
                label.classList.add("label-is-std");
            } else {
                label.classList.remove("label-is-std");
            }
        });
    });

document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".has-dropdown");

    buttons.forEach((btn) => {
        const dropdownClass = btn.dataset.dropdown;
        const dropdown = document.querySelector("." + dropdownClass);
        if (!dropdown) return;

        const close = dropdown.querySelector(".bottom-sticky-filter__close");

        // Prevent closing when clicking inside dropdown
        dropdown.addEventListener("click", (e) => {
            e.stopPropagation();
        });

        btn.onclick = (e) => {
            e.stopPropagation();

            document
                .querySelectorAll(".smart-filter__dropdown")
                .forEach((d) => (d.style.display = "none"));

            document
                .querySelectorAll(".smart-filter__item")
                .forEach((i) => i.classList.remove("is-active"));

            dropdown.style.display = "block";
            btn.classList.add("is-active");
        };

        if (close) {
            close.onclick = (e) => {
                e.stopPropagation();
                dropdown.style.display = "none";
                btn.classList.remove("is-active");
            };
        }
    });

    // Close only when clicking outside
    document.addEventListener("click", () => {
        document
            .querySelectorAll(".smart-filter__dropdown")
            .forEach((d) => (d.style.display = "none"));

        document
            .querySelectorAll(".smart-filter__item")
            .forEach((i) => i.classList.remove("is-active"));
    });
});

// Sticky scroll
$(window).on("scroll", function () {
    $(".top-filter-box, .smart-filter__row").toggleClass(
        "sticky",
        $(this).scrollTop() > 100,
    );
});

// -----------------------------common modal---------------------
$("#openModal").click(function () {
    $("#myModal").removeClass("out").addClass("active");
    $("body").addClass("modal-active");
});

// Close when clicking background
$("#myModal").click(function (e) {
    if ($(e.target).is("#myModal")) {
        $(this).addClass("out");
        $("body").removeClass("modal-active");
    }
});

// Close when clicking ×
$(".cust-close-modal").click(function () {
    $("#myModal").addClass("out");
    $("body").removeClass("modal-active");
});

// Reset after animation ends
$("#myModal").on("animationend webkitAnimationEnd", function () {
    if ($(this).hasClass("out")) {
        $(this).removeClass("active out");
    }
});

// For property list page end

// -----------------------------Contact Agent Modal---------------------
// When Contact Agent button is clicked
$(document).on("click", ".open-contact-agent-modal", function () {
    var agentName = $(this).data("agent");
    var companyName = $(this).data("company");
    var location = $(this).data("location");

    $("#modalAgentName").text(agentName || "Agent");
    $("#modalAgentCompany").text(companyName || "Company");
    $("#modalAgentLocation").text(location || "Location");

    // Reset form and hide success message
    $("#contactAgentForm")[0].reset();
    $("#contactSuccessMsg").hide();
    $("#contactAgentForm").show();
});

// Handle form submission
$(document).on("submit", "#contactAgentForm", function (e) {
    e.preventDefault();

    var formData = {
        name: $("#contactName").val(),
        email: $("#contactEmail").val(),
        country_code: $("#contactCountryCode").val(),
        phone: $("#contactPhone").val(),
        agent: $("#modalAgentName").text(),
    };

    // You can add AJAX call here to submit the form
    // For now, just show success message
    console.log("Contact Agent Form Data:", formData);

    // Hide form and show success message
    $("#contactAgentForm").hide();
    $("#contactSuccessMsg").show();

    // Auto close modal after 2 seconds
    setTimeout(function () {
        $("#contactAgentModal").modal("hide");
    }, 2000);
});

// Reset modal when closed
$("#contactAgentModal").on("hidden.bs.modal", function () {
    $("#contactAgentForm")[0].reset();
    $("#contactSuccessMsg").hide();
    $("#contactAgentForm").show();
});
// Contact Agent Modal End

// proparty-details page other charges toggle

document.addEventListener("DOMContentLoaded", () => {
    const filter = document.querySelector(".othercharge-filter.topAreaUnit");
    if (filter) filter.style.display = "none";

    document.querySelectorAll(".prop-vwapplyLoan-emi").forEach((link) =>
        link.addEventListener("click", (e) => {
            e.preventDefault();
            filter.style.display =
                filter.style.display === "none" ? "block" : "none";
        }),
    );

    const closeBtn = document.querySelector(".bottom-sticky-filter__close");
    if (closeBtn)
        closeBtn.addEventListener(
            "click",
            () => (filter.style.display = "none"),
        );
});

// Toggle view details for .viwedetails-moreitm
document.addEventListener("DOMContentLoaded", function () {
    var viewAllLinks = document.querySelectorAll('.pro-ext__list a[href="#"]');
    viewAllLinks.forEach(function (link) {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            var moreItem = this.closest("ul").querySelector(
                ".viwedetails-moreitm",
            );
            if (moreItem) {
                if (
                    moreItem.style.display === "none" ||
                    moreItem.style.display === ""
                ) {
                    moreItem.style.display = "block";
                    this.style.display = "none";
                } else {
                    moreItem.style.display = "none";
                }
            }
        });
    });
});
// End: Toggle view details for .viwedetails-moreitm

// --------------contact owener sticky button start-------------------

// Only run this logic for window width < 991px
function isMobileWidth() {
    return window.innerWidth < 991;
}

function setupContactOwnerSticky() {
    // Debounce function to improve performance
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Scroll handler with debouncing
    const handleScroll = debounce(function () {
        const scrollPosition =
            window.scrollY || document.documentElement.scrollTop;
        const propVwaction = document.querySelector(".prop-vwaction");
        if (propVwaction) {
            if (scrollPosition >= 200) {
                propVwaction.classList.add("scrolled");
            } else {
                propVwaction.classList.remove("scrolled");
            }
        }
    }, 10);

    window.addEventListener("scroll", handleScroll);

    (function () {
        "use strict";
        // Target only the main property details section
        var mainPropView = document.querySelector(".main-prop-view");
        var propVwaction = document.querySelector(".prop-vwaction");
        if (!mainPropView) {
            console.warn("Main property view section not found");
            return;
        }
        // Make only the main section scrollable
        mainPropView.style.cssText =
            "height: 100vh !important; overflow-y: auto !important; overflow-x: hidden !important; position: relative !important;";
        console.log("=== Property Section Scroll Started ===");
        // Scroll handler for main section only
        function handleScrollEvent() {
            var scrollTop = mainPropView.scrollTop || 0;
            console.log("Section scroll position:", scrollTop);
            if (propVwaction) {
                if (scrollTop >= 900) {
                    propVwaction.classList.add("scrolled");
                } else {
                    propVwaction.classList.remove("scrolled");
                }
            }
        }
        // Attach scroll listener to the main section only
        mainPropView.addEventListener("scroll", handleScrollEvent, true);
        // Check on load
        handleScrollEvent();
        console.log("=== Scroll listener attached to .main-prop-view ===");
    })();

    // Update debug indicator for main section scroll
    (function () {
        var mainPropView = document.querySelector(".main-prop-view");
        if (!mainPropView) return;
        function updateDebug() {
            var scroll = mainPropView.scrollTop || 0;
            mainPropView.setAttribute("data-scroll", Math.round(scroll));
        }
        mainPropView.addEventListener("scroll", updateDebug);
        updateDebug();
    })();
}

// Initial run if width < 991
if (isMobileWidth()) {
    setupContactOwnerSticky();
}

// Listen for resize to enable/disable sticky logic
window.addEventListener("resize", function () {
    // Remove previous listeners and styles if any (optional, for robustness)
    // For simplicity, reload on resize across threshold
    if (isMobileWidth()) {
        // If not already initialized, initialize
        if (!window._contactOwnerStickyInitialized) {
            setupContactOwnerSticky();
            window._contactOwnerStickyInitialized = true;
        }
    }
});
// --------------contact owener sticky button end-------------------
//  document.addEventListener('DOMContentLoaded', function () {
//         const selects = document.querySelectorAll('.js-choice');
//         selects.forEach(function (select) {
//             new Choices(select, {
//                 searchEnabled: false,
//                 itemSelectText: '',
//                 shouldSort: false,
//                 allowHTML: false,
//             });
//         });
//     });
document.addEventListener("click", (e) => {
    if (e.target.classList.contains("smart-filter__item")) {
        document
            .querySelectorAll(".smart-filter__item")
            .forEach((el) => el.classList.remove("smart_fil_atv"));
        e.target.classList.add("smart_fil_atv");
    }
});

$(document).ready(function () {
    function closeAllExcept($exceptWrap, $exceptDropdown) {
        $(".drop-main.show").each(function () {
            if (
                !$exceptWrap ||
                !$(this).closest(".mb-search__wrap").is($exceptWrap)
            ) {
                $(this).collapse("hide");
            }
        });

        $(".sugge-dropdown").each(function () {
            if (!$exceptDropdown || !$(this).is($exceptDropdown)) {
                $(this).hide();
            }
        });
    }

    // ── 1. Accordion opens ─────────────────────────────────────────────────
    $(document).on("show.bs.collapse", ".drop-main", function () {
        var $searchWrap = $(this).closest(".mb-search__wrap");

        // Close sibling accordions in same wrap
        $searchWrap
            .find(".drop-main.show")
            .not(this)
            .each(function () {
                $(this).collapse("hide");
            });

        // ✅ Only close sugge dropdowns OUTSIDE this wrap, not the one inside it
        var $suggeInsideWrap = $searchWrap.find(".sugge-dropdown");
        $(".sugge-dropdown").each(function () {
            if (!$(this).is($suggeInsideWrap)) {
                $(this).hide();
            }
        });
    });

    // ── 2. Sugge dropdown opens ────────────────────────────────────────────
    $(document).on("sugge:open", ".sugge-dropdown", function () {
        var $thisDropdown = $(this);
        var $thisWrap = $thisDropdown.closest(".mb-search__wrap");

        // Close all accordions outside this wrap
        $(".drop-main.show").each(function () {
            if (!$(this).closest(".mb-search__wrap").is($thisWrap)) {
                $(this).collapse("hide");
            }
        });

        // ✅ Close accordions INSIDE the same wrap too (sugge and accordion can't coexist)
        $thisWrap.find(".drop-main.show").each(function () {
            $(this).collapse("hide");
        });

        // Close other sugge dropdowns
        $(".sugge-dropdown").not($thisDropdown).hide();
    });

    // ── 3. Click outside: close everything ────────────────────────────────
    $(document).on("click", function (e) {
        var $target = $(e.target);

        var insideSugge =
            $target.closest(
                ".sugge-dropdown, .sugge-input, .sugge-tag-container",
            ).length > 0;
        var insideToggle =
            $target.closest('[data-toggle="collapse"], .drop-main').length > 0;

        if (insideSugge) {
            // Clicked sugge → close all accordions
            $(".drop-main.show").collapse("hide");
            return;
        }

        if (insideToggle) {
            // Clicked accordion toggle → close all sugge dropdowns
            $(".sugge-dropdown").hide();
            return;
        }

        // Fully outside → close everything
        if (!$target.closest(".mb-search__wrap").length) {
            closeAllExcept(null, null);
        }
    });
});

// ========== SUGGE WRAPPER (Modal only) ==========

var suggeData = [
    "Junagdh",
    "Ahmedabad",
    "Sarkhej",
    "Maninagar",
    "Satellite",
    "Bopal",
    "Gota",
];

function initSuggeWrapper($wrapper) {
    if ($wrapper.data("sugge-init")) return;
    $wrapper.data("sugge-init", true);

    var selected = [];
    var $input = $wrapper.find(".sugge-input");
    var $dropdown = $wrapper.find(".sugge-dropdown");
    var $tagContainer = $wrapper.find(".sugge-tag-container");
    var $textSection = $wrapper.find(".sugge-text-section");

    $input.on("input", function () {
        var v = $(this).val().toLowerCase();
        $dropdown.empty();
        if (!v) {
            $dropdown.hide();
            return;
        }
        $.each(suggeData, function (i, item) {
            if (item.toLowerCase().includes(v) && !selected.includes(item)) {
                $dropdown.append("<div>" + item + "</div>");
            }
        });
        $dropdown.toggle($dropdown.children().length > 0);
    });

    $dropdown.on("click", "div", function () {
        var text = $(this).text();
        selected.push(text);
        $tagContainer.append(
            '<div class="sugge-tag">' +
                text +
                ' <span><i class="las la-times"></i></span></div>',
        );
        $input.val("");
        $dropdown.hide();
        updateText();
    });

    $tagContainer.on("click", "span", function () {
        var tag = $(this).parent();
        var text = tag.clone().children().remove().end().text().trim();
        selected = $.grep(selected, function (v) {
            return v !== text;
        });
        tag.remove();
        updateText();
    });

    function updateText() {
        if (!selected.length) {
            $textSection.hide();
            return;
        }
        var templates = [
            "Top Localities in",
            "Best Houses in",
            "Trending in",
            "Flats for Sale in",
            "New Projects in",
            "Affordable Homes in",
        ];
        var html = "";
        templates.forEach(function (tmpl, i) {
            var city = selected[i % selected.length];
            html +=
                '<p class="search-result-exta">' +
                tmpl +
                ' <a href="javascript:void(0)">' +
                city +
                "</a></p>";
        });
        $textSection.html(html).show();
    }

    $(document).on("click", function (e) {
        if (!$(e.target).closest($wrapper).length) {
            $dropdown.hide();
        }
    });
}
$(document).ready(function () {
    loadCities(function () {
        console.log("Data ready");
    });
});
var oldData = [];
// ========== OLD SETUP (Outside modal only) ==========
function loadCities(callback) {
    $.ajax({
        url: "/fetch-all-cities",
        method: "GET",
        success: function (response) {
            window.oldData = response; // ✅ array of {id, city} objects
            window.oldOriginalData = response.slice(); // backup of full city list
            window.oldCityIdMap = {};
            response.forEach(function (item) {
                if (item && typeof item === "object" && item.city) {
                    window.oldCityIdMap[item.city.trim().toLowerCase()] =
                        item.id;
                } else {
                    console.error(
                        "fetch-all-cities did not return {id, city} objects — got:",
                        item,
                    );
                }
            });
            console.log("Cities loaded:", window.oldData);

            $(document).trigger("oldCitiesLoaded"); // let waiting code know data is ready

            if (callback) callback();
        },
        error: function () {
            console.error("Failed to fetch cities");
        },
    });
}
$(function () {
    var oldSelected = [];

    // window.getSelectedLocations = function () {
    //     return oldSelected.slice(); // return a copy of the array
    // };
    window.getLockedCity = function () {
    return oldSelected._lockedCity || '';
};
    // var oldData = ["Ahmedabad", "Sarkhej", "Maninagar", "Satellite", "Bopal", "Gota"];
    var isExpanded = false;

    // ---- city scoping state ----
    var oldCityLocked = false; // true once the selected city's localities are loaded
    var oldOriginalData = window.oldOriginalData || []; // backup of the full city list
    var oldCityCache = {}; // cache: { cityId: [...localities] }
    var oldCityRequestId = 0;

    window.getSelectedLocations = function () {
        return oldSelected.slice();
    };

    // oldData holds {id, city} objects before a city is locked,

    window.setSelectedCity = function (cityName) {
        oldSelectCity(cityName);
    };
    // and plain locality strings after locking — this reads either safely
    function oldGetLabel(item) {
        return item && typeof item === "object" ? item.city : item;
    }

    // INPUT SEARCH
    $(document).on(
        "input",
        "#suggeInput:not(#myModal #suggeInput)",
        function () {
            var v = $(this).val().toLowerCase();
            var $box = $(this).closest(".sugge-search-box");
            var $dd = $box.find(".sugge-dropdown");
            var selectedCities = oldSelected.map(function (city) {
                return city.toLowerCase();
            });

            $dd.empty();

            if (!v) {
                $dd.hide();
                return;
            }

            $.each(window.oldOriginalData || [], function (i, item) {
                var label = oldGetLabel(item);
                if (label.toLowerCase().includes(v) && !selectedCities.includes(label.toLowerCase())) {
                    $("<div>")
                        .attr("data-selection-type", "city")
                        .text(label)
                        .appendTo($dd);
                }
            });

            $dd.toggle($dd.children().length > 0);
        },
    );

    // CLICK SUGGESTION
    $(document).on(
        "click",
        ".sugge-search-box:not(#myModal .sugge-search-box) .sugge-dropdown div",
        function (e) {
            e.stopPropagation();

            var text = $(this).text();
            oldAddCity(text);
        },
    );

    // REMOVE TAG
    $(document).on(
        "click",
        ".sugge-tag-container:not(#myModal .sugge-tag-container) .sugge-tag span",
        function (e) {
            e.stopPropagation();

            var text = $(this).data("tag");
            var $wrapper = $(this).closest(".sugge-wrapper");

            var lockedCity = oldSelected._lockedCity;
            oldSelected = $.grep(oldSelected, function (v) {
                return v !== text;
            });
            var nextLockedCity = lockedCity;

            if (oldCityLocked && text === lockedCity) {
                oldCityLocked = false;
                nextLockedCity = oldSelected.length
                    ? oldSelected[oldSelected.length - 1]
                    : "";
                if (nextLockedCity) {
                    oldLockCityAndFetchAreas(nextLockedCity);
                } else {
                    window.oldData = window.oldOriginalData.slice();
                    window.currentCityLocalities = null;
                    $(document).trigger("cityLocalitiesLoaded", ["", []]);
                }
            }
            oldSelected._lockedCity = nextLockedCity;

            oldUpdateTags($wrapper);
            oldUpdateText($wrapper);
        },
    );

    // Bind directly because the location dropdown stops click bubbling.
    $(".top-filter-wrap-autosuggest .filter-component-cta-done").on(
        "click",
        function (e) {
            e.stopPropagation();
            if (typeof window.applyPropertyListingFilters === "function") {
                window.applyPropertyListingFilters();
            }
        },
    );

    // CLICK +N
    $(document).on(
        "click",
        ".sugge-tag-container:not(#myModal .sugge-tag-container) .sugge-tag-count",
        function (e) {
            e.stopPropagation();

            isExpanded = true;

            var $wrapper = $(this).closest(".sugge-wrapper");

            oldUpdateTags($wrapper);
        },
    );

    function oldAddCity(cityName) {
        var city = String(cityName || "").trim();
        if (!city) return;

        if (!oldSelected.some(function (selected) {
            return selected.toLowerCase() === city.toLowerCase();
        })) {
            oldSelected.push(city);
        }

        oldSelected._lockedCity = city;
        oldCityLocked = false;
        isExpanded = false;
        window.localStorage.setItem("selectedCity", city);

        $(".sugge-wrapper")
            .not("#myModal .sugge-wrapper")
            .each(function () {
                var $wrapper = $(this);
                $wrapper.find("#suggeInput").val("");
                $wrapper.find(".sugge-dropdown").hide();
                oldUpdateTags($wrapper);
                oldUpdateText($wrapper);
            });

        oldLockCityAndFetchAreas(city);
        $(document).trigger("cityChanged", [city]);
    }

    // UPDATE TAG UI
    function oldUpdateTags($wrapper) {
        var $container = $wrapper.find(".sugge-tag-container");
        var $input = $wrapper.find("#suggeInput");

        $container.empty();

        // CHANGE PLACEHOLDER
        if (oldSelected.length >= 1) {
            $input.attr("placeholder", "Add more...");
        } else {
            $input.attr("placeholder", "Enter City, Locality...");
        }

        if (!oldSelected.length) {
            isExpanded = false;
            $wrapper.removeClass("has-selected-location");

            $wrapper.removeClass(
                "all_is_showing all_is_notshowing all_is_showing_multi",
            );

            return;
        }

        $wrapper.addClass("has-selected-location");

        // MULTI CLASS
        if (oldSelected.length >= 3) {
            $wrapper.addClass("all_is_showing_multi");
        } else {
            $wrapper.removeClass("all_is_showing_multi");
        }

        if (isExpanded) {
            $wrapper
                .addClass("all_is_showing")
                .removeClass("all_is_notshowing");

            $.each(oldSelected, function (i, text) {
                $container.append(
                    '<div class="sugge-tag">' +
                        text +
                        ' <span data-tag="' +
                        text +
                        '"><i class="las la-times"></i></span></div>',
                );
            });
        } else {
            $wrapper
                .addClass("all_is_notshowing")
                .removeClass("all_is_showing");

            $container.append(
                '<div class="sugge-tag">' +
                    oldSelected[0] +
                    ' <span data-tag="' +
                    oldSelected[0] +
                    '"><i class="las la-times"></i></span></div>',
            );

            if (oldSelected.length > 1) {
                $container.append(
                    '<div class="sugge-tag sugge-tag-count">+' +
                        (oldSelected.length - 1) +
                        "</div>",
                );
            }

        }
    }

    // UPDATE TEXT BELOW
    function oldUpdateText($wrapper) {
        var $ts = $wrapper
            ? $wrapper.find(".sugge-text-section")
            : $(".sugge-text-section").not("#myModal .sugge-text-section");

        if (!oldSelected.length) {
            $ts.hide();
            return;
        }

        var templates = [
            "Top Localities in",
            "Best Houses in",
            "Trending in",
            "Flats for Sale in",
            "New Projects in",
            "Affordable Homes in",
        ];

        var html = "";

        templates.forEach(function (tmpl, i) {
            var city = oldSelected[i % oldSelected.length];

            html +=
                '<p class="search-result-exta">' +
                tmpl +
                ' <a href="javascript:void(0)">' +
                city +
                "</a></p>";
        });

        $ts.html(html).show();
    }

    // ---- Lock the given city and fetch its areas, replacing oldData ----
    function oldLockCityAndFetchAreas(cityName) {
        if (oldCityLocked) return; // already locked to a city

        var requestId = ++oldCityRequestId;
        var cityId = window.oldCityIdMap
            ? window.oldCityIdMap[cityName.trim().toLowerCase()]
            : null;
        if (!cityId) {
            console.warn(
                "No city_id found for",
                cityName,
                "- skipping area lock. Check that /fetch-all-cities returns {id, city} objects and the name matches.",
            );
            return;
        }

        function apply(areas) {
            if (requestId !== oldCityRequestId) return;
            oldCityLocked = true;
            oldSelected._lockedCity = cityName;
            window.oldData = areas;
            window.currentCityLocalities = {
                cityName: cityName,
                localities: areas
            };
            $(document).trigger("cityLocalitiesLoaded", [cityName, window.oldData]);
        }

        if (oldCityCache[cityId]) {
            apply(oldCityCache[cityId]);
            return;
        }

        $.ajax({
            url: "/fetch-localities",
            method: "GET",
            data: { city_id: cityId },
            success: function (response) {
                oldCityCache[cityId] = response;
                apply(response);
            },
            error: function () {
                console.error("Failed to fetch areas for city_id " + cityId);
            },
        });
    }

    function oldSelectCity(cityName) {
        if (!cityName) return;

        var city = String(cityName).trim();
        window.localStorage.setItem("selectedCity", city);
        oldSelected = [city];
        oldSelected._lockedCity = city;
        oldCityLocked = false;
        isExpanded = false;

        $(".sugge-wrapper")
            .not("#myModal .sugge-wrapper")
            .each(function () {
                var $wrapper = $(this);
                $wrapper.find("#suggeInput").val("");
                $wrapper.find(".sugge-dropdown").hide();
                oldUpdateTags($wrapper);
                oldUpdateText($wrapper);
            });

        oldLockCityAndFetchAreas(city);
        $(document).trigger("cityChanged", [city]);
    }

    // ---- Set Ahmedabad as default selected city on page load ----
    function setDefaultCity() {
        if (oldSelected.length) return; // don't override if user already picked something

        oldOriginalData = window.oldOriginalData || [];
        var search = new URLSearchParams(window.location.search);
        var requestedCityIds = search.getAll("city[]").concat(search.getAll("city"));
        var requestedCities = requestedCityIds.map(function (cityId) {
            return oldOriginalData.find(function (city) {
                return city && String(city.id) === cityId;
            });
        }).filter(Boolean);

        if (requestedCities.length) {
            oldSelectCity(oldGetLabel(requestedCities[0]));
            requestedCities.slice(1).forEach(function (city) {
                oldAddCity(oldGetLabel(city));
            });
            return;
        }

        oldSelectCity("Ahmedabad");
    }

    // Cities may already be loaded, or may still be loading — handle both
    if (window.oldCityIdMap) {
        setDefaultCity();
    } else {
        $(document).on("oldCitiesLoaded", function () {
            setDefaultCity();
        });
    }

    // STOP CLICK PROPAGATION
    $(document).on(
        "click",
        ".sugge-wrapper:not(#myModal .sugge-wrapper)",
        function (e) {
            e.stopPropagation();
        },
    );

    // CLICK OUTSIDE
    $(document).on("click", function (e) {
        if (
            !$(e.target).closest(".sugge-wrapper:not(#myModal .sugge-wrapper)")
                .length
        ) {
            $(".sugge-dropdown").not("#myModal .sugge-dropdown").hide();
            $(".sugge-text-section").not("#myModal .sugge-text-section").hide();

            if (isExpanded) {
                isExpanded = false;

                $(".sugge-wrapper:not(#myModal .sugge-wrapper)").each(
                    function () {
                        oldUpdateTags($(this));
                    },
                );
            }
        }
    });
});

// ========== MODAL OPEN: init sugge-wrapper inside modal ==========

$("#openModal").click(function () {
    $("#myModal").removeClass("out").addClass("active");
    $("body").addClass("modal-active");

    $("#myModal .sugge-wrapper").each(function () {
        initSuggeWrapper($(this));
    });
});

// for desktop search > value select start

$(function () {
    const trunc = (t) =>
        /\d/.test(t) ? t : t.length > 9 ? t.substring(0, 9) + "..." : t;

    const defaultLabels = {
        "desk-search-buy": "Flat",
        "desk-search-rent": "Flat",
        "desk-search-pg": "Flat Type",
        "desk-search-plot": "Residental",
        "desk-search-commercial": "Property Type",
    };

    $.each(defaultLabels, function (cls, defaultLabel) {
        const wrap = $("." + cls);

        if (!wrap.length) return;

        wrap.find(".ui-search-check").on("change", function () {
            const checked = wrap.find(".ui-search-check:checked");
            const s = [];

            checked.each(function () {
                const txt = $(this).next(".ui-search-label").text().trim();
                s.push(checked.length > 1 ? trunc(txt) : txt);
            });

            let t = defaultLabel;

            if (s.length === 1) t = s[0];
            else if (s.length === 2) t = s[0] + ", " + s[1];
            else if (s.length > 2) t = s[0] + " +" + (s.length - 1) + " more";

            wrap.find(
                "#headingOne .accordion-button",
            )[0].childNodes[0].textContent = t + " ";
        });
    });
});
$(document).ready(function () {
    // Handle each search wrapper independently
    $(".mb-search__wrap").each(function () {
        const $wrap = $(this);
        let minPrice = "";
        let maxPrice = "";

        // Get price list containers by position within THIS wrap only
        // using the content divs directly (bypasses duplicate ID issue)
        const $minList = $wrap.find(".budget-dropdown .content").eq(0);
        const $maxList = $wrap.find(".budget-dropdown .content").eq(1);

        // MIN PRICE CLICK
        $minList
            .find("li, div")
            .not(":first")
            .on("click", function () {
                $minList.find("li, div").removeClass("bud-std");
                $(this).addClass("bud-std");
                minPrice = $(this).text().trim();
                updateBudget();
            });

        // MAX PRICE CLICK
        $maxList
            .find("li, div")
            .not(":first")
            .on("click", function () {
                $maxList.find("li, div").removeClass("bud-std");
                $(this).addClass("bud-std");
                maxPrice = $(this).text().trim();
                updateBudget();
            });

        // TAB SWITCHING - also scoped to this wrap
        $wrap.find(".budget-dropdown .tab").on("click", function () {
            const $budgetDrop = $(this).closest(".budget-dropdown");
            const target = $(this).data("target"); // e.g. "#min-prices" or "#max-prices"

            $budgetDrop.find(".tab").removeClass("active");
            $(this).addClass("active");

            $budgetDrop.find(".content").removeClass("active");

            // Match by position: min=eq(0), max=eq(1)
            if (target === "#min-prices") {
                $budgetDrop.find(".content").eq(0).addClass("active");
            } else {
                $budgetDrop.find(".content").eq(1).addClass("active");
            }
        });

        function updateBudget() {
            if (minPrice && maxPrice) {
                $wrap.find(".bud-ac-btn").text(minPrice + " - " + maxPrice);
            } else if (minPrice) {
                $wrap.find(".bud-ac-btn").text(minPrice + " - Max");
            } else if (maxPrice) {
                $wrap.find(".bud-ac-btn").text("Min - " + maxPrice);
            }
        }
    });
});

//  for merge both searcher in mobile start

$(document).ready(function () {
    $(".mb-search__tab__item").on("click", function () {
        if ($(this).hasClass("mb-search__tab__postad")) return;

        let clickedText = $(this).text().trim().toLowerCase();

        $(".searcher__tab__item").each(function () {
            if ($(this).text().trim().toLowerCase() === clickedText) {
                if (!$(this).hasClass("active")) {
                    $(this).trigger("click");
                }
            }
        });
    });

    $(".searcher__tab__item").on("click", function () {
        let clickedText = $(this).text().trim().toLowerCase();

        $(".mb-search__tab__item").each(function () {
            if ($(this).text().trim().toLowerCase() === clickedText) {
                if (!$(this).hasClass("active")) {
                    $(this).trigger("click");
                }
            }
        });
    });
});

//  for merge both searcher in mobile end
 