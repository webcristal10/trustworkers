(function () {
    const endpoint = "/api/track";

    const trackingKey =
        document.currentScript?.getAttribute("data-tracking-key") ||
        window.TRUSTWORKERS_TRACKING_KEY ||
        null;

    let sessionId = localStorage.getItem("tw_session_id");

    if (!sessionId) {
        sessionId = crypto.randomUUID();
        localStorage.setItem("tw_session_id", sessionId);
    }

    let cachedGeoData = null;

async function getGeoData() {
    if (cachedGeoData) return cachedGeoData;

    try {
        const res = await fetch("https://ipapi.co/json/");
        cachedGeoData = await res.json();
        return cachedGeoData;
    } catch (e) {
        return null;
    }
}

async function sendEvent(data = {}) {
      const visitorId = localStorage.getItem("tw_visitor_id") || crypto.randomUUID();

      if (!localStorage.getItem("tw_visitor_id")) {
          localStorage.setItem("tw_visitor_id", visitorId);
      }

      const payload = {
          tracking_key: trackingKey,
          session_id: sessionId,
          visitor_id: visitorId,
          page_url: window.location.href,
          page_path: window.location.pathname,
          page_title: document.title,
          referrer: document.referrer || null,
          consent_status: "accepted",
          device_data: {
              screen_width: window.screen.width,
              screen_height: window.screen.height,
              language: navigator.language,
              timezone: Intl.DateTimeFormat().resolvedOptions().timeZone
          },
          ...data
      };

      fetch(endpoint, {
          method: "POST",
          headers: {
              "Content-Type": "application/json",
              "Accept": "application/json"
          },
          body: JSON.stringify(payload),
          keepalive: true
      }).catch(() => {});
  }

    // PAGE VIEW
    sendEvent({
        event_name: "page_view",
        event_category: "page"
    });

    // SCROLL TRACKING
    const sentScrollDepths = new Set();

    function trackScrollDepth() {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;

        if (docHeight <= 0) return;

        const scrollPercent = Math.round((scrollTop / docHeight) * 100);
        const checkpoints = [25, 50, 75, 90, 100];

        checkpoints.forEach((point) => {
            if (scrollPercent >= point && !sentScrollDepths.has(point)) {
                sentScrollDepths.add(point);

                sendEvent({
                    event_name: "scroll_depth",
                    event_category: "engagement",
                    event_data: {
                        depth: point
                    }
                });
            }
        });
    }

    let scrollTimer = null;

    window.addEventListener("scroll", function () {
        if (scrollTimer) return;

        scrollTimer = setTimeout(function () {
            trackScrollDepth();
            scrollTimer = null;
        }, 500);
    }, { passive: true });

    // ✅ CLICK TRACKING (inside IIFE)
    document.addEventListener("click", function (e) {
        const target = e.target.closest("[data-track]");

        if (!target) return;

        const eventName = target.getAttribute("data-track") || "click";
        const section = target.getAttribute("data-section") || null;
        const label = target.innerText?.trim() || null;

        sendEvent({
            event_name: eventName,
            event_category: "engagement",
            section_key: section,
            element_text: label
        });
    });
// SECTION VIEW TRACKING
const viewedSections = new Set();

const sectionObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;

        const sectionKey = entry.target.getAttribute("data-section-view");

        if (!sectionKey || viewedSections.has(sectionKey)) return;

        viewedSections.add(sectionKey);

        sendEvent({
            event_name: "section_view",
            event_category: "engagement",
            section_key: sectionKey,
            event_data: {
                visible_ratio: entry.intersectionRatio
            }
        });
    });
}, {
    threshold: 0.5
});

document.querySelectorAll("[data-section-view]").forEach(function (section) {
    sectionObserver.observe(section);
});

// HEARTBEAT (keep user active)
setInterval(function () {
    sendEvent({
        event_name: "heartbeat",
        event_category: "engagement"
    });
}, 30000); // every 5 seconds
})();
