import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { SplitText } from "gsap/SplitText";

gsap.registerPlugin(ScrollTrigger, SplitText);
gsap.defaults({ ease: "power2.out", duration: 1.1 });

// Respecteer "verminder beweging": dan staat alles er direct
const hasMotion = window.matchMedia("(prefers-reduced-motion: no-preference)").matches;

// Gelijk aan de failsafe in base/_motion.scss
const FAILSAFE = 3000;

const HERO = ".home-hero, .page-hero";
const HEADINGS = "section h2.display-5, section h2.display-6";

// Elementen die rustig infaden bij het scrollen. Afbeeldingen met een CSS hover-transform
// staan hier bewust niet tussen: daar animeren we de omringende kaart.
const REVEAL = [
    ".eyebrow",
    ".block-post",
    ".block-project",
    ".block-service",
    ".js-filter-item",
    ".home-about__text",
    ".home-about__item",
    ".home-services__item",
    ".home-services__more",
    ".home-services__media",
    ".home-team__media",
    ".home-team__text",
    ".home-team__contact",
    ".home-team__note",
    ".project-facts__item",
    ".contact-details__item",
    ".contact-details__map",
    ".footer-cta .col-lg-3 > *",
    ".builder-text",
    ".builder-media",
    ".builder-form",
    ".builder-quote",
    ".builder-gallery__media",
    ".builder-faq__item",
    ".builder-split__media",
    ".builder-split__text",
    ".builder-split__item",
    ".builder-grid__item",
    ".builder-intro__text",
    ".builder-intro__figure",
    ".builder-cards__intro",
    ".builder-card",
    ".builder-usps__item",
    ".builder-steps__item",
    ".builder-steps__button"
].join(",");

// Stagger met een maximum, zodat lange lijsten niet traag aanvoelen
const stagger = (count) => Math.min(0.1, 0.6 / count);

// Alleen zichtbare elementen onder de vouw: wat al in beeld staat mag niet wegflitsen
const isBelowFold = (el) => el.offsetParent !== null && el.getBoundingClientRect().top > window.innerHeight * 0.9;

// Titel regel voor regel; daarna de originele markup terug zodat tekst vrij kan afbreken
const splitLines = (title) => {
    const split = SplitText.create(title, { type: "lines" });
    return {
        lines: split.lines,
        vars: { opacity: 0, y: 8, duration: 1.2, stagger: 0.12, onComplete: () => split.revert() }
    };
};

// Foto's die al in beeld staan eerst laden (met maximum), zodat ze niet halverwege verschijnen
const loadImages = (images) => {
    const visible = images.filter((image) => image.getBoundingClientRect().top < window.innerHeight);
    const timeout = new Promise((resolve) => setTimeout(resolve, 800));
    return Promise.race([Promise.allSettled(visible.map((image) => image.decode())), timeout]);
};

// Home: de hele hero komt als één rustig beeld op. Faden gaat kort en vlak, bewegen loopt lang uit,
// en de onderdelen overlappen elkaar zodat er geen losse stappen te zien zijn.
const animateHomeHero = (hero) => {
    const title = hero.querySelector("h1");
    const label = hero.querySelectorAll(".eyebrow");
    const aside = hero.querySelectorAll(".home-hero__text, .contacts, .home-hero__link");
    const cards = hero.querySelectorAll(".home-card");
    const images = gsap.utils.toArray(".home-card__image", hero);
    const content = hero.querySelectorAll(".home-card__content");
    const fade = { opacity: 0, duration: 1, ease: "sine.out", clearProps: "opacity" };
    const move = { y: 5, duration: 1.8, ease: "expo.out", clearProps: "transform" };

    const intro = gsap.timeline();
    if (label.length) intro.from(label, fade, 0);
    if (title) {
        const split = SplitText.create(title, { type: "lines" });
        intro
            .from(split.lines, { ...fade, stagger: 0.1 }, 0.05)
            .from(split.lines, { ...move, y: 8, stagger: 0.1, onComplete: () => split.revert() }, 0.05);
    }
    if (aside.length) intro.from(aside, { ...fade, stagger: 0.08 }, 0.25).from(aside, { ...move, stagger: 0.08 }, 0.25);
    if (!cards.length) return;

    // Kaarten openen een fractie van boven terwijl de foto tot rust komt.
    // De hover-transition van de foto's staat uit zolang GSAP ze beweegt.
    const band = gsap.timeline({ paused: true });
    gsap.set(images, { transition: "none" });
    band.from(cards, { ...fade, duration: 1.2, ease: "power1.out" }, 0);
    band.fromTo(
        cards,
        { clipPath: "inset(3% 0% 0% 0% round 8px)" },
        { clipPath: "inset(0% 0% 0% 0% round 8px)", duration: 2, ease: "expo.out", clearProps: "clipPath" },
        0
    );
    if (images.length) {
        band.from(images, { scale: 1.03, duration: 2.4, ease: "expo.out", clearProps: "transform,transition" }, 0);
    }
    band.from(content, { ...fade, duration: 1.2 }, 0.35);
    loadImages(images).then(() => band.play());
};

const animateHero = () => {
    const hero = document.querySelector(HERO);
    const root = document.documentElement;
    if (!hero || !root.classList.contains("is-motion") || performance.now() > FAILSAFE) return;

    if (hero.matches(".home-hero")) {
        animateHomeHero(hero);
        return;
    }

    const title = hero.querySelector("h1");
    const label = hero.querySelectorAll(".page-hero__eyebrow, .breadcrumbs");
    const content = hero.querySelectorAll(".page-hero__text, .page-hero__actions, .page-hero__contacts");
    const media = hero.querySelectorAll(".page-hero__media");
    const image = hero.querySelector(".page-hero__image");
    const timeline = gsap.timeline();

    if (image) timeline.from(image, { scale: 1.02, duration: 2, clearProps: "scale" }, 0);
    if (label.length) timeline.from(label, { opacity: 0, duration: 0.9, clearProps: "opacity" }, 0);
    if (title) {
        const { lines, vars } = splitLines(title);
        timeline.from(lines, vars, 0.05);
    }
    if (content.length) timeline.from(content, { opacity: 0, y: 6, stagger: 0.1, clearProps: "opacity,transform" }, 0.25);
    if (media.length) timeline.from(media, { opacity: 0, y: 10, stagger: 0.1, clearProps: "opacity,transform" }, 0.35);
};

const animateHeadings = () => {
    gsap.utils.toArray(HEADINGS).filter(isBelowFold).forEach((title) => {
        gsap.set(title, { opacity: 0 });
        ScrollTrigger.create({
            trigger: title,
            start: "clamp(top 88%)",
            once: true,
            // Pas bij binnenkomst splitsen, zodat de regels kloppen met de actuele breedte
            onEnter: () => {
                const { lines, vars } = splitLines(title);
                gsap.set(title, { clearProps: "opacity" });
                gsap.from(lines, vars);
            }
        });
    });
};

const animateReveals = () => {
    const items = gsap.utils.toArray(REVEAL).filter((el) => {
        return !el.closest(HERO) && !el.parentElement.closest(REVEAL) && isBelowFold(el);
    });
    if (!items.length) return;

    gsap.set(items, { opacity: 0, y: 10 });
    ScrollTrigger.batch(items, {
        start: "clamp(top 90%)",
        once: true,
        onEnter: (batch) => {
            gsap.to(batch, { opacity: 1, y: 0, stagger: stagger(batch.length), overwrite: true, clearProps: "opacity,transform" });
        }
    });
};

// Lichte parallax, alleen op desktop
const animateParallax = () => {
    gsap.matchMedia().add("(min-width: 992px)", () => {
        gsap.utils.toArray(".page-hero__image").forEach((image) => {
            gsap.to(image, {
                yPercent: 3,
                ease: "none",
                scrollTrigger: { trigger: image.parentElement, start: "top top", end: "bottom top", scrub: 0.5 }
            });
        });

        gsap.utils.toArray(".page-hero__photo, .builder-intro__image").forEach((image) => {
            gsap.fromTo(
                image,
                { yPercent: -1.5, scale: 1.04 },
                {
                    yPercent: 1.5,
                    ease: "none",
                    scrollTrigger: { trigger: image.parentElement, start: "top bottom", end: "bottom top", scrub: 0.5 }
                }
            );
        });
    });
};

// Herbereken de triggers als de paginahoogte verandert (filter, FAQ, lazy afbeeldingen)
const watchHeight = () => {
    let height = document.body.offsetHeight;
    let timer;
    new ResizeObserver(() => {
        if (document.body.offsetHeight === height) return;
        height = document.body.offsetHeight;
        clearTimeout(timer);
        timer = setTimeout(() => ScrollTrigger.refresh(true), 150);
    }).observe(document.body);
};

export const initAnimations = async () => {
    const root = document.documentElement;
    if (!hasMotion) return;

    // Wacht kort op het lettertype, anders kloppen de titelregels niet
    await Promise.race([document.fonts.ready, new Promise((resolve) => setTimeout(resolve, 600))]);

    try {
        animateHero();
        animateHeadings();
        animateReveals();
        animateParallax();
        watchHeight();
    } finally {
        root.classList.remove("is-motion");
    }
};

// Items die door een filter of "meer laden" verschijnen
export const animateItems = (items) => {
    if (!hasMotion || !items.length) return;
    gsap.fromTo(
        items,
        { opacity: 0, y: 6 },
        { opacity: 1, y: 0, duration: 0.7, stagger: stagger(items.length) / 2, overwrite: true, clearProps: "opacity,transform" }
    );
};

// Mobiel menu: links na elkaar in beeld
export const animateMenu = (items) => {
    if (!hasMotion || !items.length) return;
    gsap.fromTo(
        items,
        { opacity: 0, x: 8 },
        { opacity: 1, x: 0, duration: 0.6, delay: 0.2, stagger: 0.06, overwrite: true, clearProps: "opacity,transform" }
    );
};

// In-/uitklappen (FAQ); halverwege omkeren kan
const toggles = new WeakMap();
export const toggleContent = (content, open) => {
    if (!hasMotion) {
        content.style.display = open ? "block" : "none";
        return;
    }

    if (open) content.style.display = "block";

    if (!toggles.has(content)) {
        toggles.set(
            content,
            gsap.fromTo(
                content,
                { height: 0, paddingBottom: 0, opacity: 0, overflow: "hidden" },
                {
                    height: "auto",
                    paddingBottom: getComputedStyle(content).paddingBottom,
                    opacity: 1,
                    duration: 0.45,
                    ease: "power2.inOut",
                    paused: true,
                    onReverseComplete: () => (content.style.display = "none")
                }
            )
        );
    }

    toggles.get(content)[open ? "play" : "reverse"]();
};
