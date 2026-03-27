const modal = document.getElementById('lotModal');
const modalBody = document.getElementById('modalBody');

function openLotDetails(id) {
    modal.style.display = 'block';
    modalBody.innerHTML = '<p>Loading lot details...</p>';

    fetch('get_lot.php?id=' + encodeURIComponent(id))
        .then(response => response.text())
        .then(html => {
            modalBody.innerHTML = html;
        })
        .catch(() => {
            modalBody.innerHTML = '<p>Failed to load lot details.</p>';
        });
}

function closeModal() {
    modal.style.display = 'none';
}

window.onclick = function(event) {
    if (event.target === modal) {
        closeModal();
    }
};

function saveLot(event) {
    event.preventDefault();

    const form = document.getElementById('lotForm');
    const formData = new FormData(form);

    fetch('save_lot.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const saveResult = document.getElementById('saveResult');

        if (data.success) {
            saveResult.innerHTML = '<div class="success-message">' + data.message + '</div>';
            setTimeout(() => {
                location.reload();
            }, 900);
        } else {
            saveResult.innerHTML = '<div class="error-message">' + data.message + '</div>';
        }
    })
    .catch(() => {
        const saveResult = document.getElementById('saveResult');
        saveResult.innerHTML = '<div class="error-message">An error occurred while saving.</div>';
    });
}

function resetFilters() {
    document.getElementById('searchLot').value = '';
    document.getElementById('filterStatus').value = '';

    document.querySelectorAll('.lot').forEach(lot => {
        lot.classList.remove('hidden-by-filter');
    });
}

function applyFilters() {
    const searchValue = document.getElementById('searchLot').value.trim().toLowerCase();
    const statusValue = document.getElementById('filterStatus').value.trim().toLowerCase();

    document.querySelectorAll('.lot').forEach(lot => {
        const block = (lot.dataset.block || '').toLowerCase();
        const lotNo = (lot.dataset.lot || '').toLowerCase();
        const status = (lot.dataset.status || '').toLowerCase();

        const matchesSearch =
            searchValue === '' ||
            block.includes(searchValue) ||
            lotNo.includes(searchValue) ||
            (`block ${block} lot ${lotNo}`).includes(searchValue);

        const matchesStatus =
            statusValue === '' ||
            status === statusValue;

        if (matchesSearch && matchesStatus) {
            lot.classList.remove('hidden-by-filter');
        } else {
            lot.classList.add('hidden-by-filter');
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const searchLot = document.getElementById('searchLot');
    const filterStatus = document.getElementById('filterStatus');

    if (searchLot) {
        searchLot.addEventListener('input', applyFilters);
    }

    if (filterStatus) {
        filterStatus.addEventListener('change', applyFilters);
    }
});
