// Vite-compatible imports
import jQuery from "jquery";
window.$ = window.jQuery = jQuery;

import { Swiper } from "swiper";
import { Autoplay, Navigation, Pagination } from "swiper/modules";
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";
import { Fancybox } from "@fancyapps/ui";
import { animateItems, animateMenu, initAnimations, toggleContent } from "./animations";

window.Swiper = Swiper;

// SCSS import voor Vite bundling
import "../scss/app.scss";

// Fancybox 6
Fancybox.bind("[data-fancybox]", {});

// Animaties: wacht intern op het lettertype en start dus pas na de rest van dit bestand
// (sliders, filters en menu staan dan op hun plek)
initAnimations();

const mq = {
    sm: 576,
    md: 768,
    lg: 992,
    xl: 1200
};

// Generieke Swiper initialisatie via data-attributen
document.querySelectorAll("[data-swiper]").forEach((el) => {
    new Swiper(el, {
        modules: [Autoplay, Navigation, Pagination],
        loop: el.hasAttribute("data-loop"),
        slidesPerView: Number(el.dataset.slidesPerView) || 1,
        spaceBetween: Number(el.dataset.spaceBetween) || 0,
        autoplay: el.hasAttribute("data-autoplay")
            ? { delay: Number(el.dataset.autoplay) || 5000 }
            : false,
        pagination: el.hasAttribute("data-pagination")
            ? { el: el.querySelector(".swiper-pagination"), clickable: true }
            : false,
        navigation: el.hasAttribute("data-navigation")
            ? {
                  nextEl: el.querySelector(".swiper-button-next"),
                  prevEl: el.querySelector(".swiper-button-prev")
              }
            : false
    });
});

// Projecten slider (home): teller, pijlen en voortgangsbalk
document.querySelectorAll(".js-projects-slider").forEach((el) => {
    const section = el.closest(".projects");
    const count = section.querySelector(".js-projects-count");
    const progress = section.querySelector(".js-projects-progress");
    const pad = (n) => String(n).padStart(2, "0");

    const update = (swiper) => {
        const total = swiper.slides.length;
        const current = Math.min(swiper.activeIndex + 1, total);
        if (count) count.textContent = `${pad(current)} / ${pad(total)}`;
        if (progress) progress.style.width = `${(swiper.isEnd ? 1 : current / total) * 100}%`;
    };

    new Swiper(el, {
        modules: [Navigation],
        slidesPerView: "auto",
        spaceBetween: 28,
        grabCursor: true,
        navigation: {
            prevEl: section.querySelector(".js-projects-prev"),
            nextEl: section.querySelector(".js-projects-next")
        },
        on: {
            init: update,
            slideChange: update,
            reachEnd: update
        }
    });
});

// Builder galerij: teller, pijlen en voortgangsbalk
document.querySelectorAll(".js-builder-slider").forEach((el) => {
    const section = el.closest(".builder-gallery");
    const count = section.querySelector(".js-slider-count");
    const progress = section.querySelector(".js-slider-progress");
    const pad = (n) => String(n).padStart(2, "0");

    const update = (swiper) => {
        const total = swiper.slides.length;
        const current = Math.min(swiper.activeIndex + 1, total);
        count.textContent = `${pad(current)} / ${pad(total)}`;
        progress.style.width = `${(swiper.isEnd ? 1 : current / total) * 100}%`;
    };

    new Swiper(el, {
        modules: [Navigation],
        slidesPerView: "auto",
        spaceBetween: 24,
        grabCursor: true,
        navigation: {
            prevEl: section.querySelector(".js-slider-prev"),
            nextEl: section.querySelector(".js-slider-next")
        },
        on: {
            init: update,
            slideChange: update,
            reachEnd: update
        }
    });
});

// Menu / panel
const replaceMenu = function () {
    if ($(window).width() < mq.lg) {
        $(".js-panel-inner").append($(".js-nav-bar-menu"));
    } else {
        $(".js-nav-bar-center").append($(".js-nav-bar-menu"));
        $(".panel").removeClass("panel-active");
        $(".js-nav-toggle").removeClass("is-active");
        $("html").removeClass("lock");
    }
};

replaceMenu();

$(window).on("resize", function () {
    replaceMenu();
});

$(document).on("click", ".js-nav-toggle", function (e) {
    e.preventDefault();
    $(this).toggleClass("is-active");
    $("html").toggleClass("lock");
    if ($("html").hasClass("lock")) animateMenu($(".js-panel-inner .nav-bar__menu > li").toArray());
});

// Hero-kaarten passend in de schermhoogte: geef de afstand tot onderkant kaarten door aan CSS
const setHeroCardsTop = function () {
    const cards = document.querySelector(".home-hero__cards");
    if (!cards) return;
    const style = getComputedStyle(cards);
    const offset = cards.getBoundingClientRect().top + window.scrollY + parseFloat(style.paddingTop) + parseFloat(style.paddingBottom);
    document.documentElement.style.setProperty("--hero-cards-top", `${Math.round(offset)}px`);
};
setHeroCardsTop();
$(window).on("resize", setHeroCardsTop);

// Diensten op home: foto wisselt mee met de actieve dienst
$(document).on("mouseenter focusin", ".js-services-list > li", function () {
    const index = $(this).data("index");
    $(this).addClass("is-active").siblings().removeClass("is-active");
    $(".home-services__figure").removeClass("is-active").filter(`[data-index="${index}"]`).addClass("is-active");
});

// Vaste navigatie bij scrollen
$(window).on("scroll", function () {
    if ($(window).scrollTop() > 40) {
        $(".nav-bar").addClass("nav-bar--fixed");
    } else {
        $(".nav-bar").removeClass("nav-bar--fixed");
    }
});
$(window).trigger("scroll");

// Lege paragrafen opruimen (niet de foutmelding van het aanvraagformulier, die wordt later gevuld)
$("p:not(.js-request-error)").each(function () {
    const $this = $(this);
    if ($this.html().replace(/\s|&nbsp;/g, "").length === 0) {
        $this.remove();
    }
});

// FAQ toggle
$(document).on("click", ".js-faq-toggle", function (e) {
    e.preventDefault();
    $(this).attr("aria-expanded", $(this).attr("aria-expanded") !== "true");

    const parent = $(this).closest(".js-faq").toggleClass("is-active");
    toggleContent(parent.find(".js-faq-content")[0], parent.hasClass("is-active"));
});

// Aanvraagformulier (contact): tabs en stappen
document.querySelectorAll(".js-request").forEach((section) => {
    const tabs = section.querySelectorAll(".js-request-tab");
    const forms = section.querySelectorAll(".js-request-form");
    const form = section.querySelector('.js-request-form[data-tab="plan"]');
    const steps = section.querySelectorAll(".request__step");
    const aside = section.querySelector(".request__steps");
    if (!form) return;

    const panels = form.querySelectorAll(".request__panel");
    const prev = form.querySelector(".js-request-prev");
    const next = form.querySelector(".js-request-next");
    const submit = form.querySelector(".js-request-submit");
    const error = form.querySelector(".js-request-error");
    const total = panels.length;
    let current = 1;

    const show = (step) => {
        current = step;
        panels.forEach((panel) => panel.classList.toggle("is-active", +panel.dataset.step === step));
        steps.forEach((item) => {
            item.classList.toggle("is-active", +item.dataset.step === step);
            item.classList.toggle("is-done", +item.dataset.step < step);
        });
        form.querySelector(".js-request-current").textContent = step;
        form.querySelector(".js-request-bar").style.width = `${(step / total) * 100}%`;
        prev.hidden = step === 1;
        next.hidden = step === total;
        submit.hidden = step !== total;
        error.hidden = true;
    };

    // Controle van de huidige stap; geeft een foutmelding terug of null
    const validate = () => {
        const panel = form.querySelector(`.request__panel[data-step="${current}"]`);
        const group = panel.querySelector("[data-required]");
        if (group && !group.querySelector(":checked")) return group.dataset.required;

        let message = null;
        panel.querySelectorAll("input[required], textarea[required]").forEach((field) => {
            const valid = field.checkValidity();
            field.classList.toggle("is-invalid", !valid && field.type !== "checkbox");
            if (!valid && !message) {
                message = field.type === "checkbox" ? "Ga akkoord met de verwerking van je gegevens." : "Vul de verplichte velden correct in.";
            }
        });
        return message;
    };

    const goNext = () => {
        const message = validate();
        if (message) {
            error.textContent = message;
            error.hidden = false;
            return;
        }
        show(current + 1);
    };

    next.addEventListener("click", goNext);
    prev.addEventListener("click", () => show(current - 1));

    // Enter in een veld gaat naar de volgende stap i.p.v. direct versturen
    form.addEventListener("keydown", (event) => {
        if (event.key === "Enter" && event.target.tagName === "INPUT" && current < total) {
            event.preventDefault();
            goNext();
        }
    });

    form.addEventListener("submit", (event) => {
        const message = validate();
        if (message) {
            event.preventDefault();
            error.textContent = message;
            error.hidden = false;
        }
    });

    // Terugklikken naar een eerdere stap via het overzicht links
    steps.forEach((item) => {
        item.addEventListener("click", () => {
            if (+item.dataset.step < current) show(+item.dataset.step);
        });
    });

    tabs.forEach((tab) => {
        tab.addEventListener("click", () => {
            tabs.forEach((item) => {
                item.classList.toggle("is-active", item === tab);
                item.setAttribute("aria-selected", item === tab);
            });
            forms.forEach((item) => (item.hidden = item.dataset.tab !== tab.dataset.tab));
            if (aside) aside.classList.toggle("is-muted", tab.dataset.tab !== "plan");
        });
    });

    show(1);
});

// Overzichten (nieuws, projecten): filteren, meer laden en optioneel uitgelicht/groot
document.querySelectorAll(".js-filter").forEach((section) => {
    const filters = section.querySelectorAll(".js-filter-button");
    const items = [...section.querySelectorAll(".js-filter-item")];
    const featured = section.querySelector(".js-filter-featured");
    const more = section.querySelector(".js-filter-more");
    const empty = section.querySelector(".js-filter-empty");
    const count = section.querySelector(".js-filter-count");
    const limit = +section.dataset.limit || 9;
    const large = +section.dataset.large || 0;
    const [single, plural] = (section.dataset.label || "item|items").split("|");
    let active = section.dataset.active || "all";
    let shown = limit;

    const render = () => {
        const showFeatured = active === "all" && featured;
        const matches = items.filter((item) => {
            if (showFeatured && item.hasAttribute("data-featured")) return false;
            return active === "all" || item.dataset.categories.split(" ").includes(active);
        });

        const visible = matches.slice(0, shown);
        items.forEach((item) => item.classList.add("is-hidden"));
        visible.forEach((item, index) => {
            item.classList.remove("is-hidden");
            item.classList.toggle("is-large", index < large);
        });

        if (featured) featured.hidden = !showFeatured;
        if (more) more.hidden = matches.length <= shown;
        if (empty) empty.hidden = matches.length > 0 || showFeatured;

        const total = matches.length + (showFeatured ? 1 : 0);
        if (count) count.textContent = `${total} ${total === 1 ? single : plural}`;
        filters.forEach((filter) => filter.classList.toggle("is-active", filter.dataset.filter === active));
        return visible;
    };

    filters.forEach((filter) => {
        filter.addEventListener("click", () => {
            active = filter.dataset.filter;
            shown = limit;
            const visible = render();
            animateItems(featured && !featured.hidden ? [featured, ...visible] : visible);
        });
    });

    more?.addEventListener("click", () => {
        const previous = shown;
        shown += limit;
        animateItems(render().slice(previous));
    });

    render();
});

// Footer: menu's op mobiel in- en uitklappen (animatie in CSS)
document.querySelectorAll(".js-footer-toggle").forEach((toggle) => {
    toggle.addEventListener("click", () => {
        const column = toggle.closest(".footer__column");
        const open = column.classList.toggle("is-open");
        toggle.setAttribute("aria-expanded", open);
    });
});
