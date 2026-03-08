
  function createSnowflake() {
    const snow = document.createElement("div");
    snow.className = "snow";

    const size = Math.random() * 6 + 2;
    const duration = Math.random() * 5 + 5;

    snow.style.width = size + "px";
    snow.style.height = size + "px";
    snow.style.left = Math.random() * 100 + "vw";
    snow.style.animationDuration = duration + "s";

    document.body.appendChild(snow);

    setTimeout(() => {
      snow.remove();
    }, duration * 1000);
  }

  setInterval(() => {
    createSnowflake();
  }, 100);
