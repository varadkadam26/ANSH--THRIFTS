(function () {
  'use strict';

  var prefersReducedMotion =
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var isTouchDevice =
    'ontouchstart' in window || navigator.maxTouchPoints > 0;

  var spacer = document.getElementById('scroll-spacer');
  var cursorEl = document.getElementById('custom-cursor');
  var mainCanvas = document.getElementById('main-canvas');
  var videoLeft = document.getElementById('video-left');
  var videoRight = document.getElementById('video-right');
  var blackPanel = document.getElementById('black-panel');
  var panelWrap = document.getElementById('black-panel-wrap');
  var galleryGrid = document.getElementById('gallery-grid');
  var outroOverlay = document.getElementById('outro-overlay');
  var outroInfo = document.getElementById('outro-info');
  var outroBuy = document.getElementById('outro-buy');
  var outroFooter = document.getElementById('outro-footer');
  var circleSymbol = document.getElementById('circle-symbol');

  var menuOverlay = document.getElementById('prmpt-menu-overlay');
  var menuOpenBtn = document.getElementById('menu-open-btn');
  var menuCloseBtn = document.getElementById('menu-close-btn');

  // --- 1. Fullscreen Menu ---
  if (menuOpenBtn && menuOverlay) {
    menuOpenBtn.addEventListener('click', function () {
      menuOverlay.classList.add('is-open');
      menuOverlay.setAttribute('aria-hidden', 'false');
    });
  }
  if (menuCloseBtn && menuOverlay) {
    menuCloseBtn.addEventListener('click', function () {
      menuOverlay.classList.remove('is-open');
      menuOverlay.setAttribute('aria-hidden', 'true');
    });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && menuOverlay && menuOverlay.classList.contains('is-open')) {
      menuOverlay.classList.remove('is-open');
      menuOverlay.setAttribute('aria-hidden', 'true');
    }
  });

  // --- 2. Custom Cursor (Desktop >= 1024px, non-touch) ---
  if (cursorEl && !isTouchDevice) {
    cursorEl.classList.add('is-active');
    document.addEventListener('mousemove', function (e) {
      cursorEl.style.left = e.clientX + 'px';
      cursorEl.style.top = e.clientY + 'px';
    });
  }

  // --- 3. Video Loading & Interaction ---
  var leftReady = false;
  var rightReady = false;

  function checkVideosReady() {
    if (leftReady && rightReady && mainCanvas) {
      mainCanvas.classList.add('is-ready');
    }
  }

  if (videoLeft && videoRight) {
    videoLeft.addEventListener('loadeddata', function () {
      leftReady = true;
      checkVideosReady();
    });
    videoRight.addEventListener('loadeddata', function () {
      rightReady = true;
      checkVideosReady();
    });
    // Fallback if cached or slow
    if (videoLeft.readyState >= 2) leftReady = true;
    if (videoRight.readyState >= 2) rightReady = true;
    checkVideosReady();
    setTimeout(function () {
      if (mainCanvas) mainCanvas.classList.add('is-ready');
    }, 1500);

    if (isTouchDevice || window.innerWidth < 1024) {
      // Mobile/Tablet: alternate autoplay
      if (!prefersReducedMotion) {
        videoLeft.style.display = 'block';
        videoRight.style.display = 'none';
        videoLeft.play().catch(function () {});

        videoLeft.addEventListener('ended', function () {
          videoLeft.style.display = 'none';
          videoRight.style.display = 'block';
          videoRight.currentTime = 0;
          videoRight.play().catch(function () {});
        });

        videoRight.addEventListener('ended', function () {
          videoRight.style.display = 'none';
          videoLeft.style.display = 'block';
          videoLeft.currentTime = 0;
          videoLeft.play().catch(function () {});
        });
      }
    } else {
      // Desktop: cursor X scrubbing via RAF
      var cursorX = window.innerWidth / 2;
      var activeSide = 'right';

      document.addEventListener('mousemove', function (e) {
        cursorX = e.clientX;
      });

      function scrubVideos() {
        var w = window.innerWidth;
        var center = w / 2;
        var deadZone = Math.max(30, w * 0.05);
        var distFromCenter = cursorX - center;

        if (Math.abs(distFromCenter) <= deadZone) {
          if (activeSide === 'left') {
            videoLeft.style.display = 'block';
            videoRight.style.display = 'none';
            if (!videoLeft.seeking && videoLeft.readyState >= 1) {
              videoLeft.currentTime = 0;
            }
          } else {
            videoRight.style.display = 'block';
            videoLeft.style.display = 'none';
            if (!videoRight.seeking && videoRight.readyState >= 1) {
              videoRight.currentTime = 0;
            }
          }
        } else if (distFromCenter < -deadZone) {
          activeSide = 'right';
          videoRight.style.display = 'block';
          videoLeft.style.display = 'none';
          var leftEdgeDist = center - deadZone - cursorX;
          var leftRange = Math.max(1, center - deadZone);
          var progressR = Math.min(1, Math.max(0, leftEdgeDist / leftRange));
          if (!videoRight.seeking && videoRight.duration && isFinite(videoRight.duration)) {
            videoRight.currentTime = progressR * videoRight.duration;
          }
        } else {
          activeSide = 'left';
          videoLeft.style.display = 'block';
          videoRight.style.display = 'none';
          var rightEdgeDist = cursorX - (center + deadZone);
          var rightRange = Math.max(1, w - (center + deadZone));
          var progressL = Math.min(1, Math.max(0, rightEdgeDist / rightRange));
          if (!videoLeft.seeking && videoLeft.duration && isFinite(videoLeft.duration)) {
            videoLeft.currentTime = progressL * videoLeft.duration;
          }
        }

        requestAnimationFrame(scrubVideos);
      }

      if (!prefersReducedMotion) {
        requestAnimationFrame(scrubVideos);
      }
    }
  }

  // --- 4. Scattered Gallery Grid ---
  var cards = [];

  function getCols() {
    var w = window.innerWidth;
    if (w < 640) return 2;
    if (w < 1024) return 3;
    return 4;
  }

  function buildLayout(count, cols) {
    var rows = [];
    var idx = 0;
    var r = 0;
    while (idx < count) {
      var row = new Array(cols).fill(-1);
      var a = (r * 2 + (r % 2)) % cols;
      row[a] = idx++;
      if (r % 3 === 0 && idx < count) {
        var b = (a + 2) % cols;
        if (b === a) b = (a + 1) % cols;
        row[b] = idx++;
      }
      rows.push(row);
      r++;
    }
    return rows;
  }

  function renderGrid() {
    if (!galleryGrid || !window.PRMPT_PRODUCTS) return;
    var products = window.PRMPT_PRODUCTS;
    if (!products.length) return;

    // Ensure 10 items by looping if fewer than 10
    var items = [];
    for (var i = 0; i < 10; i++) {
      items.push(products[i % products.length]);
    }

    var cols = getCols();
    var layout = buildLayout(items.length, cols);
    galleryGrid.innerHTML = '';
    cards = [];

    for (var r = 0; r < layout.length; r++) {
      for (var c = 0; c < cols; c++) {
        var cell = document.createElement('div');
        cell.className = 'bp-cell';
        var itemIdx = layout[r][c];
        if (itemIdx !== -1) {
          var p = items[itemIdx];
          var link = document.createElement('a');
          link.className = 'bp-card';
          link.href = '/product.php?slug=' + encodeURIComponent(p.slug);
          link.style.transformOrigin = c < cols / 2 ? 'right bottom' : 'left bottom';
          if (prefersReducedMotion) {
            link.style.transform = 'scale(1)';
          }

          var img = document.createElement('img');
          img.src = p.img;
          img.alt = p.name;
          img.loading = 'lazy';

          link.appendChild(img);
          cell.appendChild(link);
          cards.push(link);
        }
        galleryGrid.appendChild(cell);
      }
    }
  }

  renderGrid();

  // --- 5. GSAP ScrollTrigger & RAF Scroll Loop ---
  var vh = window.innerHeight;
  var maxScroll = 0;

  function updateDimensions() {
    vh = window.innerHeight;
    if (panelWrap) {
      maxScroll = Math.max(0, panelWrap.scrollHeight - vh);
    }
    if (spacer) {
      spacer.style.height = vh + maxScroll + 2 * vh + 'px';
    }
    if (window.ScrollTrigger) {
      window.ScrollTrigger.refresh();
    }
  }

  if (window.gsap && window.ScrollTrigger && blackPanel && !prefersReducedMotion) {
    window.gsap.registerPlugin(window.ScrollTrigger);
    window.gsap.fromTo(
      blackPanel,
      { y: function () { return window.innerHeight; } },
      {
        y: 0,
        ease: 'none',
        scrollTrigger: {
          trigger: spacer,
          start: 'top top',
          end: function () { return '+=' + window.innerHeight; },
          scrub: true,
          invalidateOnRefresh: true
        }
      }
    );
  } else if (blackPanel && prefersReducedMotion) {
    blackPanel.style.transform = 'translateY(0)';
  }

  updateDimensions();

  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      renderGrid();
      updateDimensions();
    }, 150);
  });

  var symbols = ['8', '$', '^^', '%', '/'];
  var lastScrollY = -1;
  var lastSymbolTime = 0;

  function onFrame(now) {
    var scrollY = window.scrollY || window.pageYOffset || 0;

    // Randomize circle symbol on scroll (throttled 80ms)
    if (circleSymbol && scrollY !== lastScrollY && now - lastSymbolTime > 80) {
      circleSymbol.textContent = symbols[Math.floor(Math.random() * symbols.length)];
      lastSymbolTime = now;
    }
    lastScrollY = scrollY;

    // Hide videos once scroll passes first viewport height
    if (mainCanvas) {
      mainCanvas.style.visibility = scrollY > vh ? 'hidden' : 'visible';
    }

    // Phase 2: translate inner wrapper
    if (panelWrap) {
      var phase2Offset = scrollY > vh ? -(scrollY - vh) : 0;
      panelWrap.style.transform = 'translateY(' + phase2Offset + 'px)';
    }

    // Card scale calculation
    if (!prefersReducedMotion && cards.length) {
      for (var i = 0; i < cards.length; i++) {
        var card = cards[i];
        var rect = card.getBoundingClientRect();
        var top = rect.top;
        var bottom = rect.bottom;

        if (bottom <= 0 || top >= vh) {
          card.style.transform = 'scale(0)';
        } else {
          var enter = Math.min(1, (vh - top) / (vh * 0.6));
          var exit = Math.min(1, bottom / (vh * 0.4));
          var scale = Math.max(0, Math.min(enter, exit));
          card.style.transform = 'scale(' + scale + ')';
        }
      }
    }

    // Outro phase
    var outroStart = vh + maxScroll;
    var outroProgress = 0;
    if (scrollY > outroStart) {
      outroProgress = Math.min(1, Math.max(0, (scrollY - outroStart) / Math.max(1, vh - 100)));
    }

    if (outroOverlay) {
      outroOverlay.style.opacity = String(outroProgress);
    }
    if (outroFooter) {
      outroFooter.style.opacity = String(outroProgress);
    }
    if (outroInfo) {
      var outroOffset = window.innerWidth >= 1024 ? 166 : 132;
      outroInfo.style.transform = 'translateY(' + (-outroProgress * outroOffset) + 'px)';
    }
    if (outroBuy) {
      outroBuy.style.transform = 'scale(' + outroProgress + ')';
      if (outroProgress > 0.05) {
        outroBuy.classList.add('is-visible');
      } else {
        outroBuy.classList.remove('is-visible');
      }
    }

    requestAnimationFrame(onFrame);
  }

  requestAnimationFrame(onFrame);
})();
