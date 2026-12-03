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

const buildItems = (options, placeholder) => [
    { text: placeholder, value: "" },
    ...options.map((option) => ({
        text: option.text,
        value: String(option.value),
    })),
];

const applyOptions = (select, options, selectedValue, placeholder) => {
    const items = buildItems(options, placeholder);
    const slim = getSlim(select);
    const value = selectedValue ? String(selectedValue) : "";

    if (slim) {
        slim.setData(items);
        slim.setSelected(value, false);
        return;
    }

    // Fallback tanpa SlimSelect (mis. JS init gagal).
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
 * Select bertingkat pada form Tambah/Ubah Jadwal:
 * - Program Studi -> Semester (mengikuti tipe tahun ajaran ganjil/genap)
 * - Gedung -> Kelas / Ruangan
 */
export const initScheduleForm = () => {
    const form = document.getElementById("formSchedule");
    if (!form || form.dataset.scheduleFormReady === "1") return;

    const data = parseJson("schedule-form-data");
    if (!data) return;

    const periodSelect = form.querySelector("#academic_period_id");
    const prodiSelect = form.querySelector("#prodiName");
    const semesterSelect = form.querySelector("#semester");
    const buildingSelect = form.querySelector("#building");
    const roomSelect = form.querySelector("#room_id");
    const hiddenProdi = form.querySelector("#study_program_id");
    const semesterWarning = form.querySelector("#semester-warning");
    const roomHint = form.querySelector("#room-hint");
    const studentInput = form.querySelector("#number_of_students");
    const capacityWarning = form.querySelector("#student-capacity-warning");

    if (
        !periodSelect ||
        !prodiSelect ||
        !semesterSelect ||
        !buildingSelect ||
        !roomSelect ||
        !hiddenProdi
    ) {
        return;
    }

    form.dataset.scheduleFormReady = "1";

    const studyPrograms = Array.isArray(data.studyPrograms)
        ? data.studyPrograms
        : [];
    const rooms = Array.isArray(data.rooms) ? data.rooms : [];

    const selectedRoom = () =>
        rooms.find((room) => String(room.id) === String(roomSelect.value)) || null;

    /**
     * Pastikan jumlah mahasiswa tidak melebihi kapasitas ruangan yang dipilih.
     * Mengembalikan false bila tidak valid agar submit bisa dibatalkan.
     */
    const validateCapacity = () => {
        if (!studentInput) return true;

        const room = selectedRoom();
        const students = Number(studentInput.value || 0);
        const capacity = Number(room?.chair_total || 0);
        const exceeds = Boolean(room) && students > capacity;
        const message = exceeds
            ? `Jumlah mahasiswa (${students}) melebihi kapasitas ruangan ${room.code} (${capacity} kursi).`
            : "";

        studentInput.classList.toggle("border-red-400", exceeds);
        studentInput.setCustomValidity(message);

        if (capacityWarning) {
            capacityWarning.textContent = message;
            capacityWarning.hidden = !exceeds;
        }

        return !exceeds;
    };

    const prodiByName = new Map();
    studyPrograms.forEach((prodi) => {
        const name = prodi.name || "";
        if (!name) return;

        if (!prodiByName.has(name)) prodiByName.set(name, []);
        prodiByName.get(name).push(prodi);
    });

    let isInitializing = true;

    const periodType = () => {
        const option = periodSelect.options[periodSelect.selectedIndex];
        return option?.dataset?.semesterType || "";
    };

    const matchesPeriod = (semester) => {
        const type = periodType();
        const value = Number(semester);

        if (!type || !Number.isFinite(value) || value <= 0) return true;

        return type === "even" ? value % 2 === 0 : value % 2 === 1;
    };

    const selectedProdiRecords = () =>
        prodiByName.get(prodiSelect.value) || [];

    const setWarning = (message) => {
        if (!semesterWarning) return;

        semesterWarning.textContent = message || "";
        semesterWarning.hidden = !message;
    };

    const syncHiddenProdi = () => {
        hiddenProdi.value = semesterSelect.value || "";
    };

    const rebuildSemesters = () => {
        const records = selectedProdiRecords();
        const current = hiddenProdi.value || semesterSelect.value;

        let allowed = records.filter((prodi) => matchesPeriod(prodi.semester));

        // Saat halaman pertama kali dibuka (mode edit), pertahankan prodi yang
        // sudah tersimpan walaupun semesternya tidak cocok dengan tipe periode.
        if (isInitializing) {
            const currentRecord = records.find((prodi) => prodi.id === current);
            if (currentRecord && !allowed.some((prodi) => prodi.id === currentRecord.id)) {
                allowed = [...allowed, currentRecord];
            }
        }

        const options = allowed.map((prodi) => ({
            value: prodi.id,
            text: `Semester ${prodi.semester}`,
        }));

        const selected = options.some((option) => option.value === current)
            ? current
            : options.length === 1
              ? options[0].value
              : "";

        applyOptions(semesterSelect, options, selected, "Pilih Semester");
        setDisabled(semesterSelect, !prodiSelect.value);
        syncHiddenProdi();

        if (!prodiSelect.value) {
            setWarning("");
            return;
        }

        if (records.length === 0) {
            setWarning("Data semester untuk prodi ini tidak ditemukan.");
            return;
        }

        if (options.length === 0) {
            setWarning(
                periodType() === "even"
                    ? "Prodi ini tidak memiliki semester genap pada tahun ajaran yang dipilih."
                    : "Prodi ini tidak memiliki semester ganjil pada tahun ajaran yang dipilih.",
            );
            return;
        }

        const selectedRecord = records.find((prodi) => prodi.id === selected);
        if (selectedRecord && !matchesPeriod(selectedRecord.semester)) {
            setWarning(
                `Semester ${selectedRecord.semester} tidak sesuai dengan tipe tahun ajaran ${
                    periodType() === "even" ? "genap" : "ganjil"
                } yang dipilih.`,
            );
            return;
        }

        setWarning("");
    };

    const rebuildRooms = () => {
        const building = buildingSelect.value;
        const current = roomSelect.value;

        const options = rooms
            .filter((room) => room.building === building)
            .map((room) => ({
                value: room.id,
                text: `${room.code} | (${room.chair_total ?? 0} kursi)`,
            }));

        const selected = options.some((option) => option.value === current)
            ? current
            : "";

        applyOptions(
            roomSelect,
            options,
            selected,
            building
                ? "Pilih Kelas / Ruangan"
                : "Pilih gedung terlebih dahulu",
        );
        setDisabled(roomSelect, !building);

        if (roomHint) {
            roomHint.textContent = building
                ? `${options.length} ruangan tersedia untuk gedung ini.`
                : "Pilih gedung terlebih dahulu untuk melihat daftar ruangan.";
        }

        validateCapacity();
    };

    // Inisialisasi dari pilihan yang sudah dirender server.
    rebuildSemesters();
    rebuildRooms();

    // Jaga-jaga bila gedung belum terisi tetapi ruangan sudah dipilih.
    if (!buildingSelect.value && roomSelect.value) {
        const room = rooms.find((item) => item.id === roomSelect.value);
        if (room?.building) {
            buildingSelect.value = room.building;
            rebuildRooms();
        }
    }

    isInitializing = false;

    periodSelect.addEventListener("change", rebuildSemesters);

    prodiSelect.addEventListener("change", () => {
        hiddenProdi.value = "";
        rebuildSemesters();
    });

    semesterSelect.addEventListener("change", syncHiddenProdi);

    buildingSelect.addEventListener("change", rebuildRooms);

    roomSelect.addEventListener("change", validateCapacity);
    studentInput?.addEventListener("input", validateCapacity);

    form.addEventListener("submit", (event) => {
        if (!validateCapacity()) {
            event.preventDefault();
            studentInput?.reportValidity();
            studentInput?.focus();
            return;
        }

        if (prodiSelect.value && !hiddenProdi.value) {
            event.preventDefault();
            setWarning("Pilih semester yang sesuai sebelum menyimpan jadwal.");
            semesterSelect.focus();
        }
    });
};
