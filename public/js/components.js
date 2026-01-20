import { getMarkerIcon } from "./icons.js"; // Import file icon tadi

export function createDrilldownMap({ mapId, initialView, data }) {
    const map = L.map(mapId).setView(initialView.center, initialView.zoom);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap contributors",
    }).addTo(map);

    data.forEach((province) => {
        province.cities.forEach((city) => {
            city.villages.forEach((village) => {
                village.locations.forEach((location) => {
                    // Gunakan fungsi dari file terpisah
                    const customIcon = getMarkerIcon(location.tahap);

                    const marker = L.marker(
                        [location.latitude, location.longitude],
                        { icon: customIcon }
                    );

                    marker.on("click", () =>
                        openPointCanvas({
                            id: location.id,
                            province: province.name,
                            city: city.name,
                            village: village.name,
                            provider: location.provider.name,
                            tahap: location.tahap,
                        })
                    );

                    marker.addTo(map);
                });
            });
        });
    });

    const openPointCanvas = (data) => {
        const panel = document.getElementById("mapOffCanvas");
        const content = document.getElementById("offCanvasContent");

        const tahapBadge =
            data.tahap == 2
                ? '<span class="badge bg-danger text-white">Tahap 2</span>'
                : '<span class="badge bg-primary">Tahap 1</span>';

        content.innerHTML = `
            <img src="/image/knmp.jpeg" class="mb-3 rounded img-fluid" alt="Pasar"/>
            <div class="mb-2 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark">${data.provider}</h6>
                ${tahapBadge}
            </div>
            <div class="mb-3">
                <div class="small fw-medium">Provinsi : ${data.province}</div>
                <div class="fw-medium small">Kab/Kota: ${data.city}</div>
                <div class="fw-medium small">Desa: ${data.village}</div>
            </div>
            <a href="/detail/${data.id}" class="btn btn-sm btn-primary fw-semibold rounded-pill w-100">
                Lihat Detail
            </a>
        `;

        panel.classList.add("show");
        setTimeout(() => map.invalidateSize(), 300);
    };

    window.closeOffCanvas = () => {
        document.getElementById("mapOffCanvas").classList.remove("show");
        setTimeout(() => map.invalidateSize(), 300);
    };

    return map;
}
