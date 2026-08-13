import Alpine from 'alpinejs';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

// ১. GSAP প্লাগইন কানেক্ট করা
gsap.registerPlugin(ScrollTrigger);

// ২. গ্লোবালি এভেলেবল করা (ব্লেড ফাইলে সরাসরি ব্যবহারের জন্য)
window.Alpine = Alpine;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

// ৩. Lenis Smooth Scroll (কম্পিউটারে স্মুথ স্ক্রোল হবে, মোবাইলে নরমাল থাকবে)
const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;

if (!isTouchDevice) {
    const lenis = new Lenis({
        duration: 1.2,
        smoothWheel: true,
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
    window.lenis = lenis;
}

// ৪. Alpine চালু করা
Alpine.start();

// import Alpine from 'alpinejs';

// // ১. Alpine.js সাথে সাথে শুরু হবে
// window.Alpine = Alpine;
// Alpine.start();

// // ২. পুরো সাইট লোড হয়ে যাওয়ার পর ব্যাকগ্রাউন্ডে GSAP ও Lenis লোড হবে
// window.addEventListener('load', () => {
//     requestAnimationFrame(async () => {
//         try {
//             const [{ gsap }, { ScrollTrigger }, { default: Lenis }] = await Promise.all([
//                 import('gsap'),
//                 import('gsap/ScrollTrigger'),
//                 import('lenis')
//             ]);

//             gsap.registerPlugin(ScrollTrigger);

//             window.gsap = gsap;
//             window.ScrollTrigger = ScrollTrigger;

//             // Lenis Smooth Scroll
//             const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
//             if (!isTouchDevice) {
//                 const lenis = new Lenis({
//                     duration: 1.2,
//                     easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
//                     smoothWheel: true,
//                 });
//                 lenis.on('scroll', ScrollTrigger.update);
//                 gsap.ticker.add((time) => lenis.raf(time * 1000));
//                 gsap.ticker.lagSmoothing(0);
//                 window.lenis = lenis;
//             }

//             ScrollTrigger.refresh();

//             // ৩. GSAP লোড শেষ হলে ইভেন্ট পাঠাবে
//             window.dispatchEvent(new CustomEvent('gsap-ready'));

//         } catch (error) {
//             console.error("Animation libraries failed to load:", error);
//         }
//     });
// });
