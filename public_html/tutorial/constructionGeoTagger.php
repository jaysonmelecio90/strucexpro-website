
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Construction Geo-Tagged Photo Saver</title>

  <!-- Bootstrap + Leaflet (CDNs will be cached by the SW after first load) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/piexifjs@1.0.6/piexif.js"></script>

  <meta name="theme-color" content="#0d6efd"/>

  <style>
    body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background:#f7f9fc; }
    #mainMap { height: 400px; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 4px 12px rgba(0,0,0,.15); }
    .photo-preview { position: relative; display: inline-block; margin: 10px; }
    .photo-preview img { max-width: 250px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,.2); }
    .footer-overlay {
      position: absolute; bottom: 0; width: 100%;
      background: rgba(0,0,0,.65); color: #fff; padding: 6px;
      font-size: .8rem; border-radius: 0 0 10px 10px;
    }
    .footer-overlay div { margin-bottom: 2px; }
    .meta-label { font-weight: 600; color: #f1f1f1; }
    .btn-install { display:none; }
  </style>
</head>
<body class="container py-4">
  <div class="d-flex align-items-center justify-content-between">
    <h2 class="mb-3">📍 Construction Geo-Tagged Photo</h2>
    <button id="installBtn" class="btn btn-outline-primary btn-install">Install App</button>
  </div>

  <!-- Project Info -->
  <div class="card p-3 mb-3 shadow-sm">
    <div class="row g-2">
      <div class="col-md-6">
        <label class="form-label">Project Title</label>
        <input type="text" id="projectTitle" class="form-control"/>
      </div>
      <div class="col-md-6">
        <label class="form-label">Taken by</label>
        <input type="text" id="author" class="form-control"/>
      </div>
      <div class="col-md-6">
        <label class="form-label">Location</label>
        <input type="text" id="locationName" class="form-control" placeholder="Optional description"/>
      </div>
      <div class="col-md-6">
        <label class="form-label">Description</label>
        <input type="text" id="projectDescription" class="form-control"/>
      </div>
      <div class="col-md-6">
        <label class="form-label">Date & Time</label>
        <input type="datetime-local" id="customDateTime" class="form-control"/>
      </div>
    </div>
  </div>

  <!-- Map -->
  <div id="mainMap"></div>
  <button id="btnUseLocation" class="btn btn-primary mb-3">Use My Location</button>

  <!-- Upload -->
  <input type="file" id="photoInput" multiple accept="image/*" class="form-control mb-3"/>
  <button id="exportBtn" class="btn btn-success">Export Photos</button>

  <!-- Preview -->
  <div id="preview" class="mt-3"></div>

  <script>
    // ---------- Map ----------
    const mainMap = L.map("mainMap").setView([14.5995, 120.9842], 12);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { attribution: "© OpenStreetMap contributors" }).addTo(mainMap);

    let selectedCoords = null;
    let marker = null;

    mainMap.on("click", (e) => {
      selectedCoords = e.latlng;
      if (marker) mainMap.removeLayer(marker);
      marker = L.marker(selectedCoords).addTo(mainMap);
    });

    document.getElementById("btnUseLocation").addEventListener("click", () => {
      if (!navigator.geolocation) return alert("Geolocation not supported.");
      navigator.geolocation.getCurrentPosition((pos) => {
        selectedCoords = { lat: pos.coords.latitude, lng: pos.coords.longitude };
        mainMap.setView([selectedCoords.lat, selectedCoords.lng], 15);
        if (marker) mainMap.removeLayer(marker);
        marker = L.marker(selectedCoords).addTo(mainMap);
      });
    });

    // ---------- Helpers ----------
    function formatDisplayDate(dateValue) {
      const d = dateValue ? new Date(dateValue) : new Date();
      return d.toLocaleString("en-US", {
        month: "numeric", day: "numeric", year: "numeric",
        hour: "numeric", minute: "2-digit", second: "2-digit", hour12: true,
      });
    }
    // EXIF requires "YYYY:MM:DD HH:MM:SS"
    function toExifDate(dateValue) {
      const d = dateValue ? new Date(dateValue) : new Date();
      const pad = (n) => String(n).padStart(2, "0");
      const yyyy = d.getFullYear();
      const MM = pad(d.getMonth() + 1);
      const dd = pad(d.getDate());
      const HH = pad(d.getHours());
      const mm = pad(d.getMinutes());
      const ss = pad(d.getSeconds());
      return `${yyyy}:${MM}:${dd} ${HH}:${mm}:${ss}`;
    }
    function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
      const words = (text || "").split(" ");
      let line = "", lines = [];
      for (let n = 0; n < words.length; n++) {
        const test = line + words[n] + " ";
        if (ctx.measureText(test).width > maxWidth && n > 0) {
          lines.push(line); line = words[n] + " ";
        } else line = test;
      }
      lines.push(line);
      lines.forEach((l, i) => ctx.fillText(l.trim(), x, y + i * lineHeight));
      return lines.length;
    }
    // Convert decimal degrees to [ [deg,1],[min,1],[sec*100,100] ]
    function toRationalDMS(dec) {
      const a = Math.abs(dec);
      const deg = Math.floor(a);
      const minFloat = (a - deg) * 60;
      const min = Math.floor(minFloat);
      const sec = (minFloat - min) * 60;         // seconds float
      const sec100 = Math.round(sec * 100);      // scale to /100
      return [[deg,1],[min,1],[sec100,100]];
    }
    // EXIF "XPTitle" etc. expects UCS-2 LE byte array; piexif allows raw tag numbers
    function toUcs2leByteArray(str) {
      const bytes = [];
      for (let i = 0; i < str.length; i++) {
        const code = str.charCodeAt(i);
        bytes.push(code & 0xff, (code >> 8) & 0xff);
      }
      return bytes;
    }

    // ---------- Preview ----------
    const photoInput = document.getElementById("photoInput");
    const preview = document.getElementById("preview");

    photoInput.addEventListener("change", () => {
      preview.innerHTML = "";
      if (!selectedCoords) return alert("Please select a location first.");

      const files = Array.from(photoInput.files);
      files.forEach((file) => {
        const reader = new FileReader();
        reader.onload = (e) => {
          const div = document.createElement("div");
          div.className = "photo-preview";
          div.innerHTML = `
            <img src="${e.target.result}">
            <div class="footer-overlay">
              <div><span class="meta-label">Project:</span> <span class="meta-project"></span></div>
              <div><span class="meta-label">Taken by:</span> <span class="meta-author"></span></div>
              <div><span class="meta-label">Location:</span> <span class="meta-location"></span></div>
              <div><span class="meta-label">Description:</span> <span class="meta-desc"></span></div>
              <div><span class="meta-label">Date/Time:</span> <span class="meta-date"></span></div>
            </div>`;
          preview.appendChild(div);

          const update = () => {
            const projectTitle = document.getElementById("projectTitle").value || "";
            const author = document.getElementById("author").value || "";
            const locationName = document.getElementById("locationName").value || "";
            const description = document.getElementById("projectDescription").value || "";
            const dateValue = document.getElementById("customDateTime").value;
            const displayDate = formatDisplayDate(dateValue);
            const coords = selectedCoords ? `${selectedCoords.lat.toFixed(5)}, ${selectedCoords.lng.toFixed(5)}` : "";
            div.querySelector(".meta-project").innerText = projectTitle;
            div.querySelector(".meta-author").innerText = author;
            div.querySelector(".meta-location").innerText = `${locationName}${coords ? " ("+coords+")" : ""}`;
            div.querySelector(".meta-desc").innerText = description;
            div.querySelector(".meta-date").innerText = displayDate;
          };
          update();
          ["projectTitle","author","locationName","projectDescription","customDateTime"].forEach(id => {
            document.getElementById(id).addEventListener("input", update);
          });
        };
        reader.readAsDataURL(file);
      });
    });

    // ---------- Export (Draw footer + embed EXIF) ----------
    document.getElementById("exportBtn").addEventListener("click", async () => {
      if (!selectedCoords) return alert("Please select location or use 'My Location'.");

      const files = Array.from(photoInput.files);
      if (!files.length) return alert("Please select at least one photo.");

      for (let file of files) {
        const img = await createImageBitmap(file);
        const canvas = document.createElement("canvas");
        canvas.width = img.width;
        canvas.height = img.height + 260; // space for footer
        const ctx = canvas.getContext("2d");
        ctx.drawImage(img, 0, 0);

        // Footer background
        ctx.fillStyle = "rgba(0, 0, 0, 0.7)";
        ctx.fillRect(0, img.height, canvas.width, 260);

        // Footer text
        ctx.fillStyle = "#fff";
        ctx.font = "32px Arial";
        const lineHeight = 40;
        const x = 20;
        let y = img.height + 40;

        const projectTitle = document.getElementById("projectTitle").value || "";
        const author = document.getElementById("author").value || "";
        const locationName = document.getElementById("locationName").value || "";
        const description = document.getElementById("projectDescription").value || "";
        const dateValue = document.getElementById("customDateTime").value;
        const displayDate = formatDisplayDate(dateValue);
        const exifDate = toExifDate(dateValue);
        const coordsText = `${selectedCoords.lat.toFixed(5)}, ${selectedCoords.lng.toFixed(5)}`;

        y += wrapText(ctx, `Project: ${projectTitle}`, x, y, canvas.width - 40, lineHeight) * lineHeight;
        y += wrapText(ctx, `Taken by: ${author}`, x, y, canvas.width - 40, lineHeight) * lineHeight;
        y += wrapText(ctx, `Location: ${locationName} (${coordsText})`, x, y, canvas.width - 40, lineHeight) * lineHeight;
        y += wrapText(ctx, `Description: ${description}`, x, y, canvas.width - 40, lineHeight) * lineHeight;
        wrapText(ctx, `Date/Time: ${displayDate}`, x, y, canvas.width - 40, lineHeight);

        // JPEG
        const dataUrl = canvas.toDataURL("image/jpeg", 0.9);

        // Build EXIF
        const exifObj = { "0th": {}, "Exif": {}, "GPS": {} };

        // Title (Project Title) — both XPTitle (UCS-2 LE) and ImageDescription (ASCII/UTF-8)
        const XPTitleTag = 0x9c9b; // Windows XP Title tag
        exifObj["0th"][XPTitleTag] = toUcs2leByteArray(projectTitle);
        exifObj["0th"][piexif.ImageIFD.ImageDescription] = projectTitle;

        // Author (Taken by)
        exifObj["0th"][piexif.ImageIFD.Artist] = author;

        // Date Taken
        exifObj["Exif"][piexif.ExifIFD.DateTimeOriginal] = exifDate;
        exifObj["0th"][piexif.ImageIFD.DateTime] = exifDate;

        // Optional: pack more context into UserComment
        exifObj["Exif"][piexif.ExifIFD.UserComment] = `Location: ${locationName} (${coordsText}) | Description: ${description}`;

        // GPS
        exifObj["GPS"][piexif.GPSIFD.GPSLatitudeRef] = selectedCoords.lat >= 0 ? "N" : "S";
        exifObj["GPS"][piexif.GPSIFD.GPSLatitude] = toRationalDMS(selectedCoords.lat);
        exifObj["GPS"][piexif.GPSIFD.GPSLongitudeRef] = selectedCoords.lng >= 0 ? "E" : "W";
        exifObj["GPS"][piexif.GPSIFD.GPSLongitude] = toRationalDMS(selectedCoords.lng);

        const exifBytes = piexif.dump(exifObj);
        const jpegWithExif = piexif.insert(exifBytes, dataUrl);

        // Download
        const blob = await (await fetch(jpegWithExif)).blob();
        saveAs(blob, file.name.replace(/\.[^/.]+$/, "") + "_tagged.jpg");
      }
    });

    // ---------- PWA (inline manifest + inline service worker) ----------
    // Create a minimal manifest on the fly so we stay single-file
    (function setupManifest() {
      const manifest = {
        name: "Construction Geo-Tagged Photo Saver",
        short_name: "GeoPhoto",
        start_url: ".",
        display: "standalone",
        background_color: "#ffffff",
        theme_color: "#0d6efd",
        icons: [] // optional: you can add data-URL icons here if desired
      };
      const blob = new Blob([JSON.stringify(manifest)], { type: "application/json" });
      const url = URL.createObjectURL(blob);
      const link = document.createElement("link");
      link.rel = "manifest";
      link.href = url;
      document.head.appendChild(link);
    })();

    // Simple offline service worker, inlined as a Blob
    (function registerSW() {
      if (!("serviceWorker" in navigator)) return;
      const swCode = `
        const CACHE = "geophoto-cache-v1";
        const toCache = [
          "./",
          "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css",
          "https://unpkg.com/leaflet/dist/leaflet.css",
          "https://unpkg.com/leaflet/dist/leaflet.js",
          "https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js",
          "https://cdn.jsdelivr.net/npm/piexifjs@1.0.6/piexif.js"
        ];

        self.addEventListener("install", (e) => {
          e.waitUntil((async () => {
            const cache = await caches.open(CACHE);
            try { await cache.addAll(toCache); } catch (e) { /* ignore some CDN CORS blocks */ }
            self.skipWaiting();
          })());
        });

        self.addEventListener("activate", (e) => {
          e.waitUntil((async () => {
            const keys = await caches.keys();
            await Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)));
            self.clients.claim();
          })());
        });

        self.addEventListener("fetch", (e) => {
          const req = e.request;
          if (req.method !== "GET") return;
          e.respondWith((async () => {
            const cache = await caches.open(CACHE);
            const cached = await cache.match(req);
            const fetchPromise = fetch(req).then((res) => {
              try { cache.put(req, res.clone()); } catch(e) {}
              return res;
            }).catch(() => cached);
            return cached || fetchPromise;
          })());
        });
      `;
      const blob = new Blob([swCode], { type: "text/javascript" });
      const swUrl = URL.createObjectURL(blob);
      navigator.serviceWorker.register(swUrl);
    })();

    // Add-to-home-screen (Install) prompt
    let deferredPrompt = null;
    const installBtn = document.getElementById("installBtn");
    window.addEventListener("beforeinstallprompt", (e) => {
      e.preventDefault();
      deferredPrompt = e;
      installBtn.style.display = "inline-block";
    });
    installBtn.addEventListener("click", async () => {
      if (!deferredPrompt) return;
      deferredPrompt.prompt();
      await deferredPrompt.userChoice;
      deferredPrompt = null;
      installBtn.style.display = "none";
    });
  </script>
</body>
</html>
