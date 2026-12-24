(function () {
  "use strict";

  document.documentElement.classList.add("js");

  const data = window.PORTFOLIO_DATA || {};
  const reduceMotion = Boolean(
    window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches
  );

  function escapeHtml(value) {
    return String(value == null ? "" : value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function runSafely(name, callback) {
    try {
      callback();
    } catch (error) {
      if (window.console && console.error) {
        console.error("[" + name + "]", error);
      }
    }
  }

  // ===== CUSTOM CURSOR =====
  runSafely("cursor", function initCursor() {
    const cursor = document.getElementById("cursor");
    const ring = document.getElementById("cursorRing");
    const finePointer = window.matchMedia && window.matchMedia("(pointer: fine)").matches;
    if (!cursor || !ring || !finePointer || reduceMotion) return;

    document.body.classList.add("has-custom-cursor");

    document.addEventListener("mousemove", function (event) {
      cursor.style.left = event.clientX - 6 + "px";
      cursor.style.top = event.clientY - 6 + "px";
      ring.style.left = event.clientX - 16 + "px";
      ring.style.top = event.clientY - 16 + "px";
    });

    const interactiveSelector = "a,button,input,textarea,select,.playlist-item";
    document.addEventListener("mouseover", function (event) {
      if (!event.target.closest || !event.target.closest(interactiveSelector)) return;
      cursor.style.transform = "scale(2)";
      ring.style.transform = "scale(1.5)";
    });
    document.addEventListener("mouseout", function (event) {
      if (!event.target.closest || !event.target.closest(interactiveSelector)) return;
      if (event.relatedTarget && event.relatedTarget.closest && event.relatedTarget.closest(interactiveSelector)) {
        return;
      }
      cursor.style.transform = "scale(1)";
      ring.style.transform = "scale(1)";
    });
  });

  // ===== MOBILE NAVIGATION =====
  runSafely("navigation", function initNavigation() {
    const nav = document.getElementById("siteNav");
    const toggle = document.getElementById("navToggle");
    const links = document.getElementById("navLinks");
    if (!nav || !toggle || !links) return;

    function setOpen(open) {
      nav.classList.toggle("nav-open", open);
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Tutup menu navigasi" : "Buka menu navigasi");
    }

    toggle.addEventListener("click", function () {
      setOpen(!nav.classList.contains("nav-open"));
    });

    links.addEventListener("click", function (event) {
      if (event.target.closest("a")) setOpen(false);
    });

    document.addEventListener("click", function (event) {
      if (nav.classList.contains("nav-open") && !nav.contains(event.target)) {
        setOpen(false);
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") setOpen(false);
    });

    window.addEventListener("resize", function () {
      if (window.innerWidth > 980) setOpen(false);
    });
  });

  // ===== TYPING ANIMATION =====
  runSafely("typing", function initTyping() {
    const typer = document.getElementById("typingText");
    if (!typer) return;

    const phrases =
      Array.isArray(data.phrases) && data.phrases.length
        ? data.phrases
        : ["Mahasiswa Rekayasa Perangkat Lunak @ UPI"];

    if (reduceMotion) {
      typer.textContent = phrases[0];
      return;
    }

    let phraseIndex = 0;
    let charIndex = 0;
    let deleting = false;

    function typeText() {
      const current = String(phrases[phraseIndex] || "");

      if (!deleting) {
        charIndex += 1;
        typer.textContent = current.slice(0, charIndex);
        if (charIndex >= current.length) {
          deleting = true;
          window.setTimeout(typeText, 1600);
          return;
        }
      } else {
        charIndex -= 1;
        typer.textContent = current.slice(0, Math.max(0, charIndex));
        if (charIndex <= 0) {
          deleting = false;
          phraseIndex = (phraseIndex + 1) % phrases.length;
        }
      }

      window.setTimeout(typeText, deleting ? 38 : 68);
    }

    typeText();
  });

  // ===== COUNTERS =====
  function animateCounter(element, target, suffix) {
    if (!element) return;
    const finalValue = Math.max(0, Number(target) || 0);

    if (reduceMotion) {
      element.textContent = finalValue + (suffix || "");
      return;
    }

    const step = Math.max(1, Math.ceil(finalValue / 40));
    let value = 0;
    const timer = window.setInterval(function () {
      value = Math.min(value + step, finalValue);
      element.textContent = value + (suffix || "");
      if (value >= finalValue) window.clearInterval(timer);
    }, 42);
  }

  runSafely("counters", function initCounters() {
    const stats = data.stats || {};
    const activities =
      stats.activities !== undefined ? stats.activities : stats.achievements;
    const members = stats.members !== undefined ? stats.members : stats.orgMembers;

    const start = function () {
      animateCounter(document.getElementById("projCount"), stats.projects || 0);
      animateCounter(
        document.getElementById("actCount") || document.getElementById("achCount"),
        activities || 0
      );
      animateCounter(document.getElementById("memberCount"), members || 0);
      animateCounter(document.getElementById("yearCount"), stats.years_coding || 0, "+");
    };

    if (reduceMotion) {
      start();
    } else {
      window.setTimeout(start, 900);
    }
  });

  // ===== PROJECT FILTER =====
  runSafely("filters", function initFilters() {
    const filterArea = document.getElementById("filterBtns");
    if (!filterArea) return;

    filterArea.addEventListener("click", function (event) {
      const button = event.target.closest(".filter-btn");
      if (!button) return;

      filterArea.querySelectorAll(".filter-btn").forEach(function (item) {
        item.classList.remove("active");
        item.setAttribute("aria-pressed", "false");
      });
      button.classList.add("active");
      button.setAttribute("aria-pressed", "true");

      const filter = button.dataset.filter || "all";
      document.querySelectorAll(".project-card").forEach(function (card) {
        const category = card.dataset.category || "";
        card.classList.toggle("hidden", filter !== "all" && category !== filter);
      });
    });
  });

  // ===== MUSIC PLAYER =====
  runSafely("player", function initPlayer() {
    const tracks = (Array.isArray(data.tracks) ? data.tracks : []).filter(function (track) {
      return track && typeof track === "object";
    });
    if (!tracks.length) return;

    const trackName = document.getElementById("trackName");
    const trackArtist = document.getElementById("trackArtist");
    const trackExternal = document.getElementById("trackExternal");
    const timeLabel = document.getElementById("timeLabel");
    const playBtn = document.getElementById("playBtn");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const vinyl = document.getElementById("vinyl");
    const progressBar = document.getElementById("progressBar");
    const progressFill = document.getElementById("progressFill");
    const playlist = document.getElementById("playlist");
    const playerStatus = document.getElementById("playerStatus");
    const audioElement = document.getElementById("musicAudio");
    const audio = audioElement || document.createElement("audio");

    if (!audioElement) {
      audio.preload = "metadata";
      audio.hidden = true;
      document.body.appendChild(audio);
    }

    let currentTrack = 0;
    let playing = false;
    let elapsed = 0;
    let usingRealAudio = false;

    function setStatus(message, isError) {
      if (!playerStatus) return;
      playerStatus.textContent = message || "";
      playerStatus.classList.toggle("error", Boolean(isError));
    }

    function trackAudioUrl(track) {
      const url = typeof track.audio_url === "string" ? track.audio_url.trim() : "";
      if (!url) return "";
      if (!/^(https?:\/\/|\/\/|\/|assets\/)/i.test(url)) return "";
      return url;
    }

    function parseTime(value) {
      const parts = String(value || "0:00")
        .split(":")
        .map(function (part) {
          return parseInt(part, 10) || 0;
        });
      let seconds = 0;
      parts.forEach(function (part) {
        seconds = seconds * 60 + part;
      });
      return seconds > 0 ? seconds : 180;
    }

    function formatTime(seconds) {
      const safe = Number.isFinite(seconds) && seconds > 0 ? seconds : 0;
      const total = Math.max(0, Math.floor(safe));
      const minutes = Math.floor(total / 60);
      const rest = total % 60;
      return minutes + ":" + String(rest).padStart(2, "0");
    }

    function realAudioDuration() {
      return usingRealAudio && Number.isFinite(audio.duration) && audio.duration > 0 ? audio.duration : 0;
    }

    function currentDuration() {
      const realDuration = realAudioDuration();
      if (realDuration > 0) return realDuration;
      return parseTime(tracks[currentTrack].duration);
    }

    function currentElapsed() {
      if (usingRealAudio) {
        return Number.isFinite(audio.currentTime) ? audio.currentTime : 0;
      }
      return elapsed;
    }

    function updateProgressUI() {
      const duration = currentDuration();
      const current = currentElapsed();
      const percent = duration > 0 ? Math.min(100, Math.max(0, (current / duration) * 100)) : 0;

      if (progressFill) progressFill.style.width = percent + "%";
      if (progressBar) {
        progressBar.setAttribute("aria-valuenow", String(Math.round(percent)));
        progressBar.setAttribute("aria-valuetext", formatTime(current) + " dari " + formatTime(duration));
      }
      if (timeLabel) {
        timeLabel.textContent = formatTime(current) + " / " + formatTime(duration);
      }
    }

    function renderPlaylist() {
      if (!playlist) return;
      playlist.innerHTML = tracks
        .map(function (track, index) {
          const active = index === currentTrack;
          const meta = [track.artist, track.album].filter(Boolean).join(" - ");
          const hasAudio = trackAudioUrl(track) !== "";
          return (
            '<button type="button" class="playlist-item' +
            (active ? " active" : "") +
            (hasAudio ? " has-audio" : "") +
            '" data-index="' +
            index +
            '" aria-pressed="' +
            (active ? "true" : "false") +
            '">' +
            '<span class="playlist-title">' +
            escapeHtml(track.name || "Untitled") +
            "<small>" +
            escapeHtml(meta || track.artist || "") +
            "</small></span>" +
            '<small class="playlist-meta">' +
            (hasAudio ? "" : "PREVIEW · ") +
            escapeHtml(track.duration || "0:00") +
            "</small></button>"
          );
        })
        .join("");
    }

    function updatePlayer() {
      const track = tracks[currentTrack];
      if (trackName) trackName.textContent = track.name || "Untitled";
      if (trackArtist) {
        trackArtist.textContent = [track.artist, track.album].filter(Boolean).join(" - ");
      }
      if (trackExternal) {
        const url = typeof track.external_url === "string" ? track.external_url : "";
        if (/^https?:\/\//i.test(url)) {
          trackExternal.href = url;
          trackExternal.hidden = false;
        } else {
          trackExternal.hidden = true;
          trackExternal.removeAttribute("href");
        }
      }
      renderPlaylist();
      updateProgressUI();
    }

    function updatePlayButton() {
      if (playBtn) {
        playBtn.textContent = playing ? "PAUSE" : "PLAY";
        playBtn.setAttribute("aria-label", playing ? "Jeda lagu" : "Putar lagu");
      }
      if (vinyl) vinyl.classList.toggle("playing", playing);
    }

    function loadTrackAudio(track) {
      const url = trackAudioUrl(track);
      if (!url) {
        usingRealAudio = false;
        audio.pause();
        audio.removeAttribute("src");
        if (typeof audio.load === "function") audio.load();
        return false;
      }

      let resolved = "";
      try {
        resolved = new URL(url, window.location.href).href;
      } catch (error) {
        usingRealAudio = false;
        return false;
      }

      usingRealAudio = true;
      if (audio.src !== resolved) {
        audio.src = url;
        if (typeof audio.load === "function") audio.load();
      } else {
        try {
          audio.currentTime = 0;
        } catch (error) {
          // Metadata might not be ready yet.
        }
      }
      return true;
    }

    function playRealAudio() {
      playing = true;
      updatePlayButton();
      const promise = audio.play();
      if (promise && typeof promise.catch === "function") {
        promise.catch(function (error) {
          if (error && error.name === "AbortError") return;
          if (!usingRealAudio || !audio.paused) return;
          playing = false;
          updatePlayButton();
          setStatus("Audio tidak dapat diputar. Pastikan file audio tersedia dan formatnya didukung browser.", true);
        });
      }
    }

    function setPlaying(value) {
      if (value) {
        if (usingRealAudio) {
          playRealAudio();
        } else {
          elapsed = Math.min(elapsed, currentDuration());
          playing = true;
          updatePlayButton();
        }
        return;
      }

      if (usingRealAudio) {
        playing = false;
        updatePlayButton();
        audio.pause();
      } else {
        playing = false;
        updatePlayButton();
      }
    }

    function setTrack(index, startPlaying) {
      if (usingRealAudio) {
        audio.pause();
      }

      currentTrack = ((index % tracks.length) + tracks.length) % tracks.length;
      elapsed = 0;
      playing = false;

      const track = tracks[currentTrack];
      const hasAudio = loadTrackAudio(track);

      if (hasAudio) {
        setStatus("");
      } else {
        setStatus("Mode pratinjau visual — file audio belum diunggah untuk lagu ini.");
      }

      updatePlayer();
      updatePlayButton();

      if (startPlaying === true) {
        setPlaying(true);
      }
    }

    if (playlist) {
      playlist.addEventListener("click", function (event) {
        const item = event.target.closest(".playlist-item");
        if (!item) return;
        const index = Number(item.dataset.index) || 0;
        setTrack(index, true);
      });
    }

    if (playBtn) {
      playBtn.addEventListener("click", function () {
        setPlaying(!playing);
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", function () {
        setTrack(currentTrack + 1, playing);
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener("click", function () {
        setTrack(currentTrack - 1, playing);
      });
    }

    function seekToRatio(ratio) {
      const clamped = Math.min(1, Math.max(0, ratio));
      if (usingRealAudio) {
        const duration = currentDuration();
        if (duration > 0) {
          try {
            audio.currentTime = clamped * duration;
          } catch (error) {
            // Ignore seek before metadata is ready.
          }
        }
      } else {
        elapsed = clamped * currentDuration();
      }
      updateProgressUI();
    }

    function seekToSeconds(seconds) {
      if (usingRealAudio) {
        const duration = Math.max(currentDuration(), realAudioDuration());
        const target = Math.min(Math.max(0, seconds), duration);
        try {
          audio.currentTime = target;
        } catch (error) {
          // Ignore seek before metadata is ready.
        }
      } else {
        elapsed = Math.min(Math.max(0, seconds), currentDuration());
      }
      updateProgressUI();
    }

    function seekToClientX(clientX) {
      if (!progressBar) return;
      const rect = progressBar.getBoundingClientRect();
      if (rect.width <= 0) return;
      seekToRatio((clientX - rect.left) / rect.width);
    }

    if (progressBar) {
      let dragging = false;

      progressBar.addEventListener("pointerdown", function (event) {
        dragging = true;
        if (progressBar.setPointerCapture) {
          try {
            progressBar.setPointerCapture(event.pointerId);
          } catch (error) {
            // pointer capture is optional
          }
        }
        seekToClientX(event.clientX);
        event.preventDefault();
      });

      progressBar.addEventListener("pointermove", function (event) {
        if (dragging) seekToClientX(event.clientX);
      });

      const stopDragging = function () {
        dragging = false;
      };
      progressBar.addEventListener("pointerup", stopDragging);
      progressBar.addEventListener("pointercancel", stopDragging);

      progressBar.addEventListener("keydown", function (event) {
        const current = currentElapsed();
        if (event.key === "ArrowRight") {
          seekToSeconds(current + 5);
        } else if (event.key === "ArrowLeft") {
          seekToSeconds(current - 5);
        } else if (event.key === "Home") {
          seekToSeconds(0);
        } else if (event.key === "End") {
          seekToSeconds(currentDuration());
        } else {
          return;
        }
        event.preventDefault();
      });
    }

    audio.addEventListener("play", function () {
      if (!usingRealAudio) return;
      playing = true;
      updatePlayButton();
    });

    audio.addEventListener("pause", function () {
      if (!usingRealAudio) return;
      if (audio.paused) {
        playing = false;
        updatePlayButton();
      }
    });

    audio.addEventListener("ended", function () {
      if (!usingRealAudio) return;
      if (tracks.length > 1) {
        setTrack(currentTrack + 1, true);
        return;
      }
      playing = false;
      elapsed = 0;
      updatePlayButton();
      updateProgressUI();
    });

    audio.addEventListener("loadedmetadata", function () {
      if (!usingRealAudio) return;
      updateProgressUI();
    });

    audio.addEventListener("durationchange", function () {
      if (!usingRealAudio) return;
      updateProgressUI();
    });

    audio.addEventListener("timeupdate", function () {
      if (!usingRealAudio) return;
      updateProgressUI();
    });

    audio.addEventListener("error", function () {
      if (!usingRealAudio) return;
      playing = false;
      updatePlayButton();
      updateProgressUI();
      setStatus("File audio gagal dimuat. Pastikan file tersedia dan formatnya didukung browser.", true);
    });

    let lastTick = performance.now();
    window.setInterval(function () {
      const now = performance.now();
      const delta = (now - lastTick) / 1000;
      lastTick = now;

      if (!playing) return;

      if (usingRealAudio) {
        updateProgressUI();
        return;
      }

      const duration = currentDuration();
      elapsed += delta;

      if (elapsed >= duration) {
        if (tracks.length > 1) {
          setTrack(currentTrack + 1, true);
          return;
        }
        elapsed = 0;
        setPlaying(false);
        updateProgressUI();
        return;
      }

      updateProgressUI();
    }, 250);

    setTrack(0, false);
  });

  // ===== SCROLL REVEAL =====
  runSafely("reveal", function initReveal() {
    const elements = Array.from(document.querySelectorAll(".reveal, .edu-item"));
    if (!elements.length) return;

    if (reduceMotion || !("IntersectionObserver" in window)) {
      elements.forEach(function (element) {
        element.classList.add("visible");
      });
      return;
    }

    const observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: "0px 0px -40px 0px" }
    );

    elements.forEach(function (element) {
      observer.observe(element);
    });
  });

  // ===== ACTIVE NAV HIGHLIGHT =====
  runSafely("scrollspy", function initScrollSpy() {
    const sections = Array.from(document.querySelectorAll("section[id]"));
    const navLinks = Array.from(document.querySelectorAll(".site-nav .nav-links a"));
    if (!sections.length || !navLinks.length) return;

    const linkByHash = new Map();
    navLinks.forEach(function (link) {
      try {
        const url = new URL(link.getAttribute("href"), window.location.href);
        if (url.hash) linkByHash.set(url.hash, link);
      } catch (error) {
        // ignore malformed URL
      }
    });

    function update() {
      let current = "";
      const marker = window.scrollY + 140;
      sections.forEach(function (section) {
        if (marker >= section.offsetTop) current = section.id;
      });

      navLinks.forEach(function (link) {
        const isActive = linkByHash.get("#" + current) === link;
        link.classList.toggle("active", isActive);
        if (isActive) {
          link.setAttribute("aria-current", "location");
        } else {
          link.removeAttribute("aria-current");
        }
      });
    }

    let ticking = false;
    window.addEventListener(
      "scroll",
      function () {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(function () {
          update();
          ticking = false;
        });
      },
      { passive: true }
    );

    update();
  });

  // ===== CONTACT FORM =====
  runSafely("contact", function initContactForm() {
    const form = document.getElementById("contactForm");
    if (!form) return;

    const alertBox = document.getElementById("contactFormAlert");
    const field = function (name) {
      return form.elements.namedItem(name);
    };

    function showMessage(message, type) {
      if (!alertBox) return;
      alertBox.textContent = message;
      alertBox.className = "form-alert " + (type || "error");
      alertBox.hidden = false;
    }

    form.addEventListener("submit", function (event) {
      const name = String(field("name") ? field("name").value : "").trim();
      const email = String(field("email") ? field("email").value : "").trim();
      const subject = String(field("subject") ? field("subject").value : "").trim();
      const message = String(field("message") ? field("message").value : "").trim();

      let error = "";
      if (name.length < 2 || name.length > 100) {
        error = "Nama harus 2 sampai 100 karakter.";
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || email.length > 150) {
        error = "Email tidak valid.";
      } else if (!subject || subject.length > 180) {
        error = "Subjek wajib diisi dan maksimal 180 karakter.";
      } else if (message.length < 10 || message.length > 2000) {
        error = "Pesan harus 10 sampai 2000 karakter.";
      }

      if (error) {
        event.preventDefault();
        showMessage(error, "error");
        return;
      }

      const isStatic = form.dataset.static === "true" || data.staticForm === true;
      if (isStatic) {
        event.preventDefault();
        const to = data.contactEmail || "raihanwijayaputra9.0@gmail.com";
        const body = "Nama: " + name + "\nEmail: " + email + "\n\n" + message;
        window.location.href =
          "mailto:" +
          to +
          "?subject=" +
          encodeURIComponent(subject) +
          "&body=" +
          encodeURIComponent(body);
        showMessage("Aplikasi email akan terbuka untuk mengirim pesan ke " + to + ".", "success");
        return;
      }

      if (alertBox) alertBox.hidden = true;
    });
  });
})();
