import { createDrilldownMap } from "./mapComponent.js";

const data = window.KNMP_DATA.map;

createDrilldownMap({
    mapId: "map",
    initialView: {
        center: [-2.5, 118],
        zoom: 5,
    },
    data: data,
});
