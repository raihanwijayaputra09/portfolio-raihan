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
    const rawTracks = (Array.isArray(data.tracks) ? data.tracks : []).filter(function (track) {
      return track && typeof track === "object";
    });
    if (!rawTracks.length) return;

    function normalizeYoutubeId(value) {
      if (typeof value !== "string" || !value.trim()) return null;
      const candidate = value.trim();
      if (/^[A-Za-z0-9_-]{11}$/.test(candidate)) return candidate;
      try {
        const url = new URL(candidate, window.location.href);
        const host = url.hostname.replace(/^(www|m|music)\./i, "").toLowerCase();
        let id = "";
        if (host === "youtu.be") {
          id = url.pathname.split("/").filter(Boolean)[0] || "";
        } else if (host === "youtube.com" || host === "youtube-nocookie.com") {
          id = url.searchParams.get("v") || "";
          if (!id) {
            const parts = url.pathname.split("/").filter(Boolean);
            if (
              parts.length > 1 &&
              ["embed", "shorts", "live", "v"].indexOf(parts[0].toLowerCase()) !== -1
            ) {
              id = parts[1];
            }
          }
        }
        return /^[A-Za-z0-9_-]{11}$/.test(id) ? id : null;
      } catch (error) {
        return null;
      }
    }

    function isDirectAudioUrl(value) {
      if (typeof value !== "string") return false;
      return /^https?:\/\/[^\s]+\.(mp3|m4a|ogg|oga|wav|webm|aac|flac)([?#].*)?$/i.test(value.trim());
    }

    const tracks = rawTracks.map(function (track) {
      const externalUrl = typeof track.external_url === "string" ? track.external_url.trim() : "";
      const uploadedUrl = typeof track.audio_url === "string" ? track.audio_url.trim() : "";
      const youtubeId = normalizeYoutubeId(track.youtube_id) || normalizeYoutubeId(externalUrl);
      let audioUrl = "";
      if (uploadedUrl && /^(https?:\/\/|\/)/i.test(uploadedUrl)) {
        audioUrl = uploadedUrl;
      } else if (externalUrl && !youtubeId && isDirectAudioUrl(externalUrl)) {
        audioUrl = externalUrl;
      }
      return Object.assign({}, track, {
        _audioUrl: audioUrl,
        _youtubeId: youtubeId,
        _externalUrl: /^https?:\/\//i.test(externalUrl) ? externalUrl : ""
      });
    });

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
    const audioPlayer = document.getElementById("audioPlayer");
    const mediaEmbed = document.getElementById("mediaEmbed");
    const ytContainer = document.getElementById("ytPlayer");
    const playerStatus = document.getElementById("playerStatus");

    let currentTrack = 0;
    let playing = false;
    let mode = "none";
    let currentSourceKey = "";
    let elapsed = 0;
    let ytPlayer = null;
    let ytPlayerReady = false;
    let ytVideoId = "";
    let ytPending = null;
    let ytApiRequested = false;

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
      return seconds > 0 ? seconds : 0;
    }

    function formatTime(seconds) {
      const total = Math.max(0, Math.floor(Number(seconds) || 0));
      const minutes = Math.floor(total / 60);
      const rest = total % 60;
      return minutes + ":" + String(rest).padStart(2, "0");
    }

    function trackSource(track) {
      if (!track) return { type: "none" };
      if (track._audioUrl) return { type: "audio", src: track._audioUrl };
      if (track._youtubeId) return { type: "youtube", id: track._youtubeId };
      return { type: "none" };
    }

    function getElapsed() {
      if (mode === "audio" && audioPlayer) {
        return Number(audioPlayer.currentTime) || 0;
      }
      if (mode === "youtube" && ytPlayer && ytPlayerReady && typeof ytPlayer.getCurrentTime === "function") {
        return Number(ytPlayer.getCurrentTime()) || 0;
      }
      return elapsed;
    }

    function getDuration() {
      if (mode === "audio" && audioPlayer) {
        const audioDuration = Number(audioPlayer.duration);
        if (isFinite(audioDuration) && audioDuration > 0) return audioDuration;
      }
      if (mode === "youtube" && ytPlayer && ytPlayerReady && typeof ytPlayer.getDuration === "function") {
        const ytDuration = Number(ytPlayer.getDuration());
        if (isFinite(ytDuration) && ytDuration > 0) return ytDuration;
      }
      return parseTime(tracks[currentTrack].duration);
    }

    function updateProgressUI() {
      const duration = getDuration();
      const position = Math.max(0, getElapsed());
      const percent = duration > 0 ? Math.min(100, Math.max(0, (position / duration) * 100)) : 0;
      if (progressFill) progressFill.style.width = percent + "%";
      if (progressBar) progressBar.setAttribute("aria-valuenow", String(Math.round(percent)));
      if (timeLabel) {
        timeLabel.textContent = formatTime(position) + " / " + formatTime(duration);
      }
    }

    function setStatus(message) {
      if (!playerStatus) return;
      playerStatus.textContent = message || "";
      playerStatus.hidden = !message;
    }

    function renderPlaylist() {
      if (!playlist) return;
      playlist.innerHTML = tracks
        .map(function (track, index) {
          const active = index === currentTrack;
          const meta = [track.artist, track.album].filter(Boolean).join(" - ");
          const source = trackSource(track);
          const badge =
            source.type === "youtube"
              ? '<span class="playlist-badge">YT</span>'
              : source.type === "audio"
                ? '<span class="playlist-badge">AUDIO</span>'
                : "";
          return (
            '<button type="button" class="playlist-item' +
            (active ? " active" : "") +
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
            '<span class="playlist-meta">' +
            badge +
            "<small>" +
            escapeHtml(track.duration || "") +
            "</small></span>" +
            "</button>"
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
        if (track._externalUrl) {
          trackExternal.href = track._externalUrl;
          trackExternal.textContent = track._youtubeId ? "Buka di YouTube ->" : "Open track ->";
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

    function pauseMedia() {
      if (audioPlayer) {
        try {
          audioPlayer.pause();
        } catch (error) {
          // ignore
        }
      }
      if (ytPlayer && ytPlayerReady && typeof ytPlayer.pauseVideo === "function") {
        try {
          ytPlayer.pauseVideo();
        } catch (error) {
          // ignore
        }
      }
    }

    function handleEnded() {
      if (tracks.length > 1) {
        setTrack(currentTrack + 1, true);
        return;
      }
      playing = false;
      elapsed = 0;
      updatePlayButton();
      updateProgressUI();
    }

    function ensureYoutubeApi() {
      if (window.YT && window.YT.Player) return true;
      if (!ytApiRequested && !document.getElementById("youtube-iframe-api")) {
        ytApiRequested = true;
        const previousCallback = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = function () {
          if (typeof previousCallback === "function") previousCallback();
          const pending = ytPending;
          ytPending = null;
          if (pending) createYoutubePlayer(pending.videoId, pending.autoplay);
        };
        const script = document.createElement("script");
        script.id = "youtube-iframe-api";
        script.src = "https://www.youtube.com/iframe_api";
        script.async = true;
        script.onerror = function () {
          ytApiRequested = false;
          ytPending = null;
          playing = false;
          updatePlayButton();
          setStatus("Player YouTube gagal dimuat. Periksa koneksi internet atau buka link lagu.");
        };
        document.head.appendChild(script);
      }
      return !!(window.YT && window.YT.Player);
    }

    function loadYoutube(videoId, autoplay) {
      if (!ytContainer) {
        playing = false;
        updatePlayButton();
        setStatus("Area player YouTube tidak ditemukan di halaman.");
        return;
      }
      if (window.YT && window.YT.Player) {
        createYoutubePlayer(videoId, autoplay);
        return;
      }
      ytPending = { videoId: videoId, autoplay: autoplay };
      ensureYoutubeApi();
    }

    function createYoutubePlayer(videoId, autoplay) {
      if (!ytContainer) return;
      if (ytPlayer && ytPlayerReady && typeof ytPlayer.loadVideoById === "function") {
        if (ytVideoId !== videoId) {
          ytVideoId = videoId;
          if (autoplay) {
            ytPlayer.loadVideoById(videoId);
          } else {
            ytPlayer.cueVideoById(videoId);
          }
        } else if (autoplay) {
          ytPlayer.playVideo();
        } else {
          ytPlayer.pauseVideo();
        }
        return;
      }
      if (ytPlayer && !ytPlayerReady) {
        return;
      }

      ytContainer.innerHTML = "";
      const mount = document.createElement("div");
      ytContainer.appendChild(mount);
      ytVideoId = videoId;
      ytPlayerReady = false;
      ytPlayer = new window.YT.Player(mount, {
        width: "100%",
        height: "100%",
        videoId: videoId,
        playerVars: {
          rel: 0,
          modestbranding: 1,
          playsinline: 1
        },
        events: {
          onReady: function () {
            ytPlayerReady = true;
            const activeSource = trackSource(tracks[currentTrack]);
            if (mode !== "youtube" || activeSource.type !== "youtube") return;
            if (activeSource.id !== ytVideoId) {
              ytVideoId = activeSource.id;
              if (playing) {
                ytPlayer.loadVideoById(ytVideoId);
              } else {
                ytPlayer.cueVideoById(ytVideoId);
              }
              return;
            }
            if (playing) {
              ytPlayer.playVideo();
            } else if (typeof ytPlayer.cueVideoById === "function") {
              ytPlayer.cueVideoById(ytVideoId);
            }
          },
          onStateChange: function (event) {
            if (mode !== "youtube") return;
            if (event.data === 1) {
              playing = true;
              updatePlayButton();
              setStatus("");
            } else if (event.data === 2) {
              playing = false;
              updatePlayButton();
            } else if (event.data === 0) {
              handleEnded();
            }
          },
          onError: function () {
            playing = false;
            updatePlayButton();
            setStatus("Video YouTube tidak dapat diputar di halaman ini. Coba buka link lagunya.");
          }
        }
      });
    }

    function syncCurrentMedia(autoplay) {
      const track = tracks[currentTrack];
      const source = trackSource(track);

      if (source.type === "none") {
        mode = "none";
        currentSourceKey = "";
        pauseMedia();
        if (audioPlayer) {
          audioPlayer.removeAttribute("src");
          try {
            audioPlayer.load();
          } catch (error) {
            // ignore
          }
        }
        if (mediaEmbed) mediaEmbed.hidden = true;
        setStatus("Sumber audio belum tersedia untuk lagu ini. Tambahkan link YouTube atau upload file audio lewat admin.");
        playing = false;
        updatePlayButton();
        updateProgressUI();
        return;
      }

      setStatus("");

      if (source.type === "audio") {
        if (ytPlayer && ytPlayerReady && typeof ytPlayer.pauseVideo === "function") {
          try {
            ytPlayer.pauseVideo();
          } catch (error) {
            // ignore
          }
        }
        if (mediaEmbed) mediaEmbed.hidden = true;
        if (!audioPlayer) {
          playing = false;
          updatePlayButton();
          setStatus("Elemen audio tidak ditemukan di halaman.");
          return;
        }
        mode = "audio";
        const key = "audio:" + source.src;
        if (currentSourceKey !== key || !audioPlayer.getAttribute("src")) {
          currentSourceKey = key;
          audioPlayer.src = source.src;
          try {
            audioPlayer.load();
          } catch (error) {
            // ignore
          }
        }
        if (autoplay) {
          const result = audioPlayer.play();
          if (result && typeof result.catch === "function") {
            result.catch(function () {
              playing = false;
              updatePlayButton();
              setStatus("Audio tidak dapat diputar otomatis. Klik PLAY untuk mencoba lagi.");
            });
          }
        } else {
          try {
            audioPlayer.pause();
          } catch (error) {
            // ignore
          }
        }
        return;
      }

      mode = "youtube";
      if (audioPlayer) {
        try {
          audioPlayer.pause();
        } catch (error) {
          // ignore
        }
      }
      if (mediaEmbed) mediaEmbed.hidden = false;
      currentSourceKey = "youtube:" + source.id;
      loadYoutube(source.id, autoplay);
    }

    function setTrack(index, startPlaying) {
      currentTrack = ((index % tracks.length) + tracks.length) % tracks.length;
      elapsed = 0;
      playing = startPlaying === undefined ? playing : Boolean(startPlaying);
      updatePlayer();
      syncCurrentMedia(playing);
      updatePlayButton();
    }

    function setPlaying(value) {
      const source = trackSource(tracks[currentTrack]);
      if (value) {
        if (source.type === "none") {
          playing = false;
          updatePlayButton();
          setStatus("Sumber audio belum tersedia untuk lagu ini. Tambahkan link YouTube atau upload file audio lewat admin.");
          return;
        }
        playing = true;
        updatePlayButton();
        if (mode === source.type && currentSourceKey !== "") {
          if (mode === "audio" && audioPlayer && audioPlayer.getAttribute("src")) {
            const result = audioPlayer.play();
            if (result && typeof result.catch === "function") {
              result.catch(function () {
                playing = false;
                updatePlayButton();
                setStatus("Audio tidak dapat diputar. Klik PLAY untuk mencoba lagi.");
              });
            }
          } else if (mode === "youtube" && ytPlayer && ytPlayerReady) {
            ytPlayer.playVideo();
          } else {
            syncCurrentMedia(true);
          }
        } else {
          syncCurrentMedia(true);
        }
        return;
      }
      playing = false;
      pauseMedia();
      updatePlayButton();
    }

    function seekToRatio(ratio) {
      const duration = getDuration();
      if (duration <= 0) return;
      const target = Math.min(duration, Math.max(0, ratio * duration));
      if (mode === "audio" && audioPlayer) {
        try {
          audioPlayer.currentTime = target;
        } catch (error) {
          // ignore
        }
      } else if (mode === "youtube" && ytPlayer && ytPlayerReady && typeof ytPlayer.seekTo === "function") {
        try {
          ytPlayer.seekTo(target, true);
        } catch (error) {
          // ignore
        }
      } else {
        elapsed = target;
      }
      updateProgressUI();
    }

    if (audioPlayer) {
      audioPlayer.addEventListener("loadedmetadata", updateProgressUI);
      audioPlayer.addEventListener("durationchange", updateProgressUI);
      audioPlayer.addEventListener("timeupdate", function () {
        if (mode === "audio") updateProgressUI();
      });
      audioPlayer.addEventListener("ended", function () {
        if (mode === "audio") handleEnded();
      });
      audioPlayer.addEventListener("play", function () {
        if (mode === "audio") {
          playing = true;
          updatePlayButton();
        }
      });
      audioPlayer.addEventListener("pause", function () {
        if (mode === "audio" && !audioPlayer.ended && audioPlayer.currentTime > 0 && !audioPlayer.seeking) {
          playing = false;
          updatePlayButton();
        }
      });
      audioPlayer.addEventListener("error", function () {
        if (mode === "audio") {
          playing = false;
          updatePlayButton();
          setStatus("File audio tidak dapat diputar. Pastikan format didukung browser atau unggah ulang file.");
        }
      });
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
        setTrack(currentTrack + 1);
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener("click", function () {
        setTrack(currentTrack - 1);
      });
    }

    function seekToClientX(clientX) {
      if (!progressBar) return;
      const rect = progressBar.getBoundingClientRect();
      if (rect.width <= 0) return;
      const ratio = Math.min(1, Math.max(0, (clientX - rect.left) / rect.width));
      seekToRatio(ratio);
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
        const duration = getDuration();
        if (duration <= 0) return;
        const current = getElapsed();
        if (event.key === "ArrowRight") {
          seekToRatio((current + 5) / duration);
        } else if (event.key === "ArrowLeft") {
          seekToRatio((current - 5) / duration);
        } else if (event.key === "Home") {
          seekToRatio(0);
        } else if (event.key === "End") {
          seekToRatio(1);
        } else {
          return;
        }
        event.preventDefault();
      });
    }

    window.setInterval(function () {
      if (!playing) return;
      if (mode === "audio") {
        updateProgressUI();
      } else if (mode === "youtube" && ytPlayer && ytPlayerReady) {
        updateProgressUI();
      }
    }, 250);

    updatePlayer();
    updatePlayButton();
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
