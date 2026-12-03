const parseJson = (id) => {
    const el = document.getElementById(id);
    if (!el) return null;

    try {
        return JSON.parse(el.textContent || "{}");
    } catch {
        return null;
    }
};

const getSlim = (select) => select?.slim || select?.slimSelect || null;

const applyOptions = (select, options, selectedValue, placeholder) => {
    const items = [
        { text: placeholder, value: "" },
        ...options.map((option) => ({
            text: option.text,
            value: String(option.value),
        })),
    ];
    const slim = getSlim(select);
    const value = selectedValue ? String(selectedValue) : "";

    if (slim) {
        slim.setData(items);
        slim.setSelected(value, false);
        return;
    }

    select.innerHTML = "";
    items.forEach((item) => {
        const option = document.createElement("option");
        option.value = item.value;
        option.textContent = item.text;
        select.appendChild(option);
    });
    select.value = value;
};

const setDisabled = (select, disabled) => {
    select.disabled = disabled;

    const slim = getSlim(select);
    if (slim) {
        disabled ? slim.disable() : slim.enable();
    }
};

/**
 * Select bertingkat pada form Tambah/Ubah Inventaris:
 * - Gedung -> Lokasi Ruangan
 * room_id tetap opsional ("Tanpa Ruangan").
 */
export const initInventoryForm = () => {
    const form = document.getElementById("formInventory");
    if (!form || form.dataset.inventoryFormReady === "1") return;

    const data = parseJson("inventory-form-data");
    if (!data) return;

    const buildingSelect = form.querySelector("#inventory_building");
    const roomSelect = form.querySelector("#room_id");
    const roomHint = form.querySelector("#inventory-room-hint");

    if (!buildingSelect || !roomSelect) return;

    form.dataset.inventoryFormReady = "1";

    const rooms = Array.isArray(data.rooms) ? data.rooms : [];
    let isInitializing = true;

    const rebuildRooms = () => {
        const building = buildingSelect.value;
        const current = roomSelect.value;

        const options = rooms
            .filter((room) => room.building === building)
            .map((room) => ({
                value: room.id,
                text: `${room.code} | ${room.type_label}`,
            }));

        // "Tanpa Ruangan" selalu tersedia (room_id nullable).
        const selected = options.some((option) => option.value === current)
            ? current
            : "";

        applyOptions(
            roomSelect,
            options,
            selected,
            building ? "Tanpa Ruangan" : "Pilih gedung terlebih dahulu",
        );
        setDisabled(roomSelect, !building);

        if (roomHint) {
            roomHint.textContent = building
                ? `${options.length} ruangan tersedia untuk gedung ini. Pilih "Tanpa Ruangan" jika aset tidak ditempatkan di ruangan.`
                : 'Pilih gedung terlebih dahulu untuk melihat daftar ruangan, atau biarkan kosong untuk "Tanpa Ruangan".';
        }
    };

    // Inisialisasi dari pilihan yang sudah dirender server.
    rebuildRooms();

    // Jaga-jaga bila gedung belum terisi tetapi ruangan sudah dipilih (edit/old).
    if (!buildingSelect.value && roomSelect.value) {
        const room = rooms.find((item) => item.id === roomSelect.value);
        if (room?.building) {
            buildingSelect.value = room.building;
            rebuildRooms();
        }
    }

    isInitializing = false;

    buildingSelect.addEventListener("change", rebuildRooms);
};
