tsParticles.load("tsparticles", {
  fullScreen: { enable: false },
  background: {
    color: { value: "transparent" },
  },
  fpsLimit: 60,
  interactivity: {
    events: {
      onClick: { enable: true, mode: "push" },
      onHover: {
        enable: true,
        mode: "grab", // Back to grab (cleaner than repulse)
        parallax: { enable: false }
      },
      resize: true,
    },
    modes: {
      push: { quantity: 4 },
      grab: { distance: 200, links: { opacity: 1 } },
    },
  },
  particles: {
    color: { value: "#00ff88" },
    shadow: {
      enable: true,
      color: "#00ff88",
      blur: 10,
    },
    links: {
      color: "#00ff88",
      distance: 150,
      enable: true,
      opacity: 0.3, 
      width: 1,
      triangles: {
        enable: false, // Disabled mesh to reduce clutter/confusion
        opacity: 0,
        color: "#00ff88"
      }
    },
    collisions: { enable: true },
    move: {
      direction: "none",
      enable: true,
      outModes: { default: "bounce" },
      random: false,
      speed: 1.5, // Smoother
      straight: false,
    },
    number: {
      density: { enable: true, area: 800 },
      value: 40, // Less crowded
    },
    opacity: {
      value: 0.7,
      random: false,
    },
    shape: {
      type: "polygon", // Hexagons
      options: {
        polygon: {
          nb_sides: 6
        }
      }
    },
    size: {
      value: { min: 2, max: 4 }, // Slightly smaller
    },
  },
  detectRetina: true,
});
