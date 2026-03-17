gsap.registerPlugin(ScrollTrigger, ScrollSmoother);


ScrollTrigger.create({
  markers: true,
  start: "top 6%",
  trigger: ".main",
  toggleClass: { targets: ".nav", className: "nav-active" },
});

// let smoother = ScrollSmoother.create({
//   wrapper: '#main',
//   content: '#m-cont'
// });

gsap.to(".box", {
  x: -900,
  duration: 3,
  scrollTrigger: {
    trigger: ".box",
    start: "top 80%",
    end: "top 30%",
    scrub: 3,
    toggleActions: "restart none none none",
    markers: true
  }
});



var tl = gsap.timeline({delay: 1, repeat: -1, yoyo: true});

//sequenced one-after-the-other
  tl.to(".box1", {duration: 1, rotation: -360}, 1)
    .to(".box2", {duration: 2, x: -200, ease: 'elastic.out'}, "-=1.75")
    .to(".box3", {duration: 2,  x: 200, ease: 'expo.out'}, "+=2");

    gsap.registerEffect({
      name: "Title",
      effect: (targets, config) => {
        return gsap.from(targets, {opacity:0, y: -100})
      }
    });


gsap.registerPlugin(SplitText);

let sfims = new SplitText('.split', {type: 'chars'});
let chars = sfims.chars;

gsap.from(
  chars, {
    yPercent: 150,
    stagger: 0.03,
    ease: 'back.out',
    duration: 1,
    scrollTrigger: {
      trigger: ".split", scrub: 1,
      start: "top%",
    toggleActions: "restart none none none",
    markers: true
    }
  }
)





