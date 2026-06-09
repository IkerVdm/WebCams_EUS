(function () {
  function createVideo(url, poster) {
    var video = document.createElement("video");
    video.className = "don-pesca-viewer-media";
    video.controls = true;
    video.autoplay = true;
    video.muted = true;
    video.playsInline = true;
    video.setAttribute("playsinline", "playsinline");
    if (poster) {
      video.poster = poster;
    }
    video.dataset.hlsBound = "0";
    video.dataset.mediaUrl = url || "";
    return video;
  }

  function mountHls(video, url) {
    if (!url) {
      return;
    }

    if (video._donPescaHls) {
      video._donPescaHls.destroy();
      video._donPescaHls = null;
    }

    if (window.Hls && window.Hls.isSupported()) {
      var hls = new window.Hls();
      hls.loadSource(url);
      hls.attachMedia(video);
      video._donPescaHls = hls;
      video.dataset.hlsBound = "1";
      return;
    }

    video.src = url;
  }

  function renderPlayer(viewer, option) {
    var canvas = viewer.querySelector(".don-pesca-viewer-canvas");
    var title = viewer.querySelector(".don-pesca-viewer-title");
    var subtitle = viewer.querySelector(".don-pesca-viewer-subtitle");
    var link = viewer.querySelector(".don-pesca-viewer-link a");
    var type = option.dataset.playerType || "iframe";
    var mediaUrl = option.dataset.mediaUrl || "";
    var posterUrl = option.dataset.posterUrl || "";
    var sourceUrl = option.dataset.sourceUrl || "";

    if (!canvas) {
      return;
    }

    canvas.innerHTML = "";

    if (type === "youtube") {
      var iframe = document.createElement("iframe");
      iframe.className = "don-pesca-viewer-media";
      iframe.src = "https://www.youtube.com/embed/" + mediaUrl + "?autoplay=1&mute=1&rel=0&playsinline=1";
      iframe.title = option.dataset.label || "";
      iframe.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen";
      iframe.loading = "lazy";
      iframe.referrerPolicy = "strict-origin-when-cross-origin";
      iframe.allowFullscreen = true;
      canvas.appendChild(iframe);
    } else if (type === "hls") {
      var video = createVideo(mediaUrl, posterUrl);
      canvas.appendChild(video);
      mountHls(video, mediaUrl);
    } else if (type === "image") {
      var image = document.createElement("img");
      image.className = "don-pesca-viewer-media don-pesca-viewer-image";
      image.src = mediaUrl;
      image.alt = option.dataset.label || "";
      image.loading = "lazy";
      canvas.appendChild(image);
    } else {
      var frame = document.createElement("iframe");
      frame.className = "don-pesca-viewer-media";
      frame.src = mediaUrl;
      frame.title = option.dataset.label || "";
      frame.loading = "lazy";
      frame.referrerPolicy = "strict-origin-when-cross-origin";
      frame.allowFullscreen = true;
      canvas.appendChild(frame);
    }

    if (title) {
      title.textContent = option.dataset.label || "";
    }

    if (subtitle) {
      subtitle.textContent = option.dataset.meta || "";
    }

    if (link) {
      link.href = sourceUrl || "#";
    }
  }

  function setupViewer(viewer) {
    var select = viewer.querySelector(".don-pesca-viewer-select");
    if (!select) {
      return;
    }

    function sync() {
      var option = select.options[select.selectedIndex];
      if (!option) {
        return;
      }

      renderPlayer(viewer, option);
    }

    select.addEventListener("change", sync);
    sync();
  }

  function setupAdmin() {
    var list = document.querySelector(".don-pesca-admin-list");
    var addButton = document.querySelector(".don-pesca-add-row");
    var template = document.getElementById("tmpl-don-pesca-webcam-row");

    if (!list || !addButton || !template) {
      return;
    }

    function bindRemoveButtons(scope) {
      scope.querySelectorAll(".don-pesca-remove-row").forEach(function (button) {
        if (button.dataset.bound === "1") {
          return;
        }

        button.dataset.bound = "1";
        button.addEventListener("click", function () {
          var row = button.closest(".don-pesca-admin-row");
          if (row) {
            row.remove();
          }
        });
      });
    }

    addButton.addEventListener("click", function () {
      var index = parseInt(list.dataset.nextIndex || "0", 10);
      var html = template.innerHTML.replace(/{{INDEX}}/g, String(index));
      list.insertAdjacentHTML("beforeend", html);
      list.dataset.nextIndex = String(index + 1);
      bindRemoveButtons(list);
    });

    bindRemoveButtons(list);
  }

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".don-pesca-viewer").forEach(setupViewer);
    setupAdmin();
  });
})();
