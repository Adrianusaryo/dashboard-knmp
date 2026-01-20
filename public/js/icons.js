// icons.js
export const getMarkerIcon = (tahap) => {
    // Tahap 1 = Biru (Default), Tahap 2 = Merah
    const colorClass = tahap == 2 ? "marker-red" : "marker-blue";

    return L.icon({
        iconUrl:
            "https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png",
        shadowUrl:
            "https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png",
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41],
        className: colorClass, // Ini yang membedakan warnanya nanti di CSS
    });
};
