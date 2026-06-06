(function () {
  const data = window.PORTFOLIO_DATA || {};

  const cursor = document.getElementById("cursor");
  const ring = document.getElementById("cursorRing");
  if (cursor && ring && window.matchMedia("(pointer: fine)").matches) {
    document.addEventListener("mousemove", (event) => {
      cursor.style.left = event.clientX - 6 + "px";
      cursor.style.top = event.clientY - 6 + "px";
      ring.style.left = event.clientX - 16 + "px";
      ring.style.top = event.clientY - 16 + "px";
    });

    document.querySelectorAll("a,button,input,textarea,select").forEach((element) => {
      element.addEventListener("mouseenter", () => {
        cursor.style.transform = "scale(2)";
        ring.style.transform = "scale(1.5)";
      });
      element.addEventListener("mouseleave", () => {
        cursor.style.transform = "scale(1)";
        ring.style.transform = "scale(1)";
      });
    });
  }

  const typer = document.getElementById("typingText");
  const phrases = Array.isArray(data.phrases) && data.phrases.length ? data.phrases : ["Software Engineering Student @ UPI"];
  let phraseIndex = 0;
  let charIndex = 0;
  let deleting = false;

  function typeText() {
    if (!typer) return;
    const current = phrases[phraseIndex] || "";

    if (!deleting) {
      charIndex += 1;
      typer.textContent = current.slice(0, charIndex);
      if (charIndex === current.length) {
        deleting = true;
        setTimeout(typeText, 1600);
        return;
      }
    } else {
      charIndex -= 1;
      typer.textContent = current.slice(0, charIndex);
      if (charIndex === 0) {
        deleting = false;
        phraseIndex = (phraseIndex + 1) % phrases.length;
      }
    }

    setTimeout(typeText, deleting ? 38 : 68);
  }
  typeText();

  function animateCounter(element, target, suffix) {
    if (!element) return;
    const finalValue = Number(target) || 0;
    const step = Math.max(1, Math.ceil(finalValue / 40));
    let value = 0;
    const timer = setInterval(() => {
      value = Math.min(value + step, finalValue);
      element.textContent = value + (suffix || "");
      if (value >= finalValue) clearInterval(timer);
    }, 42);
  }

  setTimeout(() => {
    const stats = data.stats || {};
    animateCounter(document.getElementById("projCount"), stats.projects || 0);
    animateCounter(document.getElementById("achCount"), stats.achievements || 0);
    animateCounter(document.getElementById("yearCount"), stats.years_coding || 0, "+");
  }, 900);

  const filterArea = document.getElementById("filterBtns");
  if (filterArea) {
    filterArea.addEventListener("click", (event) => {
      const button = event.target.closest(".filter-btn");
      if (!button) return;

      document.querySelectorAll(".filter-btn").forEach((item) => item.classList.remove("active"));
      button.classList.add("active");

      const filter = button.dataset.filter;
      document.querySelectorAll(".project-card").forEach((card) => {
        const category = card.dataset.category;
        card.classList.toggle("hidden", filter !== "all" && category !== filter);
      });
    });
  }

  const tracks = Array.isArray(data.tracks) ? data.tracks : [];
  let currentTrack = 0;
  let playing = false;
  let progress = 35;

  const trackName = document.getElementById("trackName");
  const trackArtist = document.getElementById("trackArtist");
  const timeLabel = document.getElementById("timeLabel");
  const playBtn = document.getElementById("playBtn");
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");
  const vinyl = document.getElementById("vinyl");
  const progressFill = document.getElementById("progressFill");
  const playlist = document.getElementById("playlist");

  function renderPlaylist() {
    if (!playlist) return;
    playlist.innerHTML = tracks.map((track, index) => {
      const active = index === currentTrack ? " active" : "";
      const artist = track.artist ? " - " + track.artist : "";
      const duration = track.duration || "0:00";
      return `<button type="button" class="playlist-item${active}" data-index="${index}">
        <span>${escapeHtml(track.name || "Untitled")}<small>${escapeHtml(artist)}</small></span>
        <small>${escapeHtml(duration)}</small>
      </button>`;
    }).join("");
  }

  function updatePlayer() {
    if (!tracks.length) return;
    const track = tracks[currentTrack];
    if (trackName) trackName.textContent = track.name || "Untitled";
    if (trackArtist) trackArtist.textContent = [track.artist, track.album].filter(Boolean).join(" - ");
    if (timeLabel) timeLabel.textContent = "0:00 / " + (track.duration || "0:00");
    renderPlaylist();
  }

  function escapeHtml(value) {
    return String(value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  if (playlist) {
    playlist.addEventListener("click", (event) => {
      const item = event.target.closest(".playlist-item");
      if (!item) return;
      currentTrack = Number(item.dataset.index) || 0;
      updatePlayer();
    });
  }

  if (playBtn) {
    playBtn.addEventListener("click", () => {
      playing = !playing;
      playBtn.textContent = playing ? "PAUSE" : "PLAY";
      if (vinyl) vinyl.classList.toggle("playing", playing);
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      if (!tracks.length) return;
      currentTrack = (currentTrack + 1) % tracks.length;
      updatePlayer();
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      if (!tracks.length) return;
      currentTrack = (currentTrack - 1 + tracks.length) % tracks.length;
      updatePlayer();
    });
  }

  setInterval(() => {
    if (!playing || !progressFill) return;
    progress = (progress + 0.3) % 100;
    progressFill.style.width = progress + "%";
  }, 300);

  updatePlayer();

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) entry.target.classList.add("visible");
    });
  }, { threshold: 0.1 });

  document.querySelectorAll(".reveal, .edu-item").forEach((element) => observer.observe(element));

  const sections = document.querySelectorAll("section[id]");
  window.addEventListener("scroll", () => {
    let current = "";
    sections.forEach((section) => {
      if (window.scrollY >= section.offsetTop - 120) current = section.id;
    });

    document.querySelectorAll(".nav-links a").forEach((link) => {
      const isActive = link.getAttribute("href") === "#" + current;
      link.classList.toggle("active", isActive);
    });
  });
})();
