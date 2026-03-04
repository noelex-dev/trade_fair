<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trade Fair Exhibitors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px 0;
        }
        .container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .search-filter-section {
            padding-bottom: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .search-filter-section input,
        .search-filter-section select {
        }
        table {
            margin-top: 20px;
        }
        .btn-sm {
            margin: 2px;
        }
        .action-buttons {
            white-space: nowrap;
        }
        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .form-group {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Trade Fair Exhibitors</h1>

        <div id="alertContainer"></div>

        <div class="search-filter-section">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" id="searchInput" placeholder="Search by name, country, or category">
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <select class="form-select" id="countryFilter">
                            <option value="">Filter by Country</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="button" id="clearCountryBtn" title="Clear country filter" style="display: none;">✕</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <select class="form-select" id="categoryFilter">
                            <option value="">Filter by Category</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="button" id="clearCategoryBtn" title="Clear category filter" style="display: none;">✕</button>
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#addExhibitorModal">Add</button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Country</th>
                        <th>Category</th>
                        <th>Website</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="exhibitorTable">
                    <tr>
                        <td colspan="5" class="text-center">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
            <nav id="paginationNav"></nav>
            <p class="mb-0 text-muted" style="font-size: 0.875rem;" id="resultInfo"></p>
            <div class="d-inline-flex align-items-center gap-2">
                <label for="perPageSelect" class="mb-0">Per page:</label>
                <select class="form-select form-select-sm" style="width: auto;" id="perPageSelect">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addExhibitorModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Exhibitor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nameInput">Name</label>
                        <input type="text" class="form-control" id="nameInput" placeholder="e.g., Apple Inc">
                        <div class="invalid-feedback">Name is required.</div>
                    </div>
                    <div class="form-group">
                        <label for="countryInput">Country</label>
                        <input type="text" class="form-control" id="countryInput" placeholder="e.g., USA">
                        <div class="invalid-feedback">Country is required.</div>
                    </div>
                    <div class="form-group">
                        <label for="categoryInput">Category</label>
                        <input type="text" class="form-control" id="categoryInput" placeholder="e.g., Technology">
                        <div class="invalid-feedback">Category is required.</div>
                    </div>
                    <div class="form-group">
                        <label for="websiteInput">Website</label>
                        <input type="text" class="form-control" id="websiteInput" placeholder="e.g., https://example.com">
                        <div class="invalid-feedback">Please enter a valid website URL (e.g., https://example.com).</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="addBtn">Add</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editExhibitorModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Exhibitor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editNameInput">Name</label>
                        <input type="text" class="form-control" id="editNameInput" placeholder="e.g., Apple Inc">
                        <div class="invalid-feedback">Name is required.</div>
                    </div>
                    <div class="form-group">
                        <label for="editCountryInput">Country</label>
                        <input type="text" class="form-control" id="editCountryInput" placeholder="e.g., USA">
                        <div class="invalid-feedback">Country is required.</div>
                    </div>
                    <div class="form-group">
                        <label for="editCategoryInput">Category</label>
                        <input type="text" class="form-control" id="editCategoryInput" placeholder="e.g., Technology">
                        <div class="invalid-feedback">Category is required.</div>
                    </div>
                    <div class="form-group">
                        <label for="editWebsiteInput">Website</label>
                        <input type="text" class="form-control" id="editWebsiteInput" placeholder="e.g., https://example.com">
                        <div class="invalid-feedback">Please enter a valid website URL (e.g., https://example.com).</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="editBtn">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentEditId = null;
        let currentPage = 1;
        let currentPerPage = 10;
        let allExhibitors = [];

        function formatWebsiteUrl(url) {
            if (!url) return '';
            url = url.trim();
            if (!url) return '';
            if (!/^https?:\/\//i.test(url)) {
                url = 'https://' + url;
            }
            return url;
        }

        function isValidUrl(url) {
            if (!url) return true;
            const urlPattern = /^https?:\/\/.+\..+$/i;
            return urlPattern.test(url);
        }

        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alertContainer');
            const alertId = 'alert-' + Date.now();
            const alertHtml = `
                <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            alertContainer.insertAdjacentHTML('beforeend', alertHtml);
            
            setTimeout(() => {
                const alertElement = document.getElementById(alertId);
                if (alertElement) {
                    alertElement.remove();
                }
            }, 4000);
        }

        function getPaginatedData() {
            const start = (currentPage - 1) * currentPerPage;
            const end = start + currentPerPage;
            return allExhibitors.slice(start, end);
        }

        function getTotalPages() {
            return Math.ceil(allExhibitors.length / currentPerPage);
        }

        function renderPagination() {
            const totalPages = getTotalPages();
            let paginationHtml = '<ul class="pagination mb-0">';
            
            if (currentPage > 1) {
                paginationHtml += `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${currentPage - 1})">← Prev</a></li>`;
            } else {
                paginationHtml += `<li class="page-item disabled"><span class="page-link">← Prev</span></li>`;
            }
            
            let startPage = Math.max(1, currentPage - 1);
            let endPage = Math.min(totalPages, startPage + 2);
            
            if (endPage - startPage < 2) {
                startPage = Math.max(1, totalPages - 2);
                endPage = totalPages;
            }
            
            for (let i = startPage; i <= endPage; i++) {
                if (i === currentPage) {
                    paginationHtml += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
                } else {
                    paginationHtml += `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${i})">${i}</a></li>`;
                }
            }
            
            if (currentPage < totalPages) {
                paginationHtml += `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${currentPage + 1})">Next →</a></li>`;
            } else {
                paginationHtml += `<li class="page-item disabled"><span class="page-link">Next →</span></li>`;
            }
            
            paginationHtml += '</ul>';
            document.getElementById('paginationNav').innerHTML = totalPages > 1 ? paginationHtml : '';
        }

        function renderResultInfo() {
            const totalPages = getTotalPages();
            if (allExhibitors.length === 0) {
                document.getElementById('resultInfo').textContent = '';
                return;
            }
            const start = (currentPage - 1) * currentPerPage + 1;
            const end = Math.min(currentPage * currentPerPage, allExhibitors.length);
            document.getElementById('resultInfo').textContent = `Showing ${start} to ${end} of ${allExhibitors.length} results`;
        }

        function goToPage(page) {
            const totalPages = getTotalPages();
            if (page >= 1 && page <= totalPages) {
                currentPage = page;
                renderTable();
            }
        }

        function renderTable() {
            const paginatedData = getPaginatedData();
            let tableHtml = '';
            if (paginatedData.length === 0) {
                tableHtml = '<tr><td colspan="5" class="text-center">No exhibitors found</td></tr>';
            } else {
                paginatedData.forEach(exhibitor => {
                    tableHtml += `
                        <tr>
                            <td>${exhibitor.name}</td>
                            <td>${exhibitor.country}</td>
                            <td>${exhibitor.category}</td>
                            <td>
                                ${exhibitor.website ? 
                                    `<a href="${exhibitor.website}" target="_blank" class="btn btn-sm btn-info">View Website</a>` : 
                                    'N/A'
                                }
                            </td>
                            <td class="action-buttons">
                                <button class="btn btn-sm btn-warning" onclick="openEditModal(${exhibitor.id}, '${exhibitor.name}', '${exhibitor.country}', '${exhibitor.category}', '${exhibitor.website || ''}')">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="deleteExhibitor(${exhibitor.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                });
            }
            document.getElementById('exhibitorTable').innerHTML = tableHtml;
            renderPagination();
            renderResultInfo();
        }

        function loadExhibitors(searchTerm = '', country = '', category = '') {
            let url = '/api/exhibitors?';
            if (searchTerm) url += 'search=' + encodeURIComponent(searchTerm) + '&';
            if (country) url += 'country=' + encodeURIComponent(country) + '&';
            if (category) url += 'category=' + encodeURIComponent(category) + '&';
            url = url.slice(0, -1);

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    allExhibitors = data;
                    currentPage = 1;
                    renderTable();
                    loadFilterOptions(country, category);
                });
        }

        function loadFilterOptions(selectedCountry = '', selectedCategory = '') {
            fetch('/api/exhibitors')
                .then(response => response.json())
                .then(data => {
                    let countries = [...new Set(data.map(e => e.country))].sort();
                    let categories = [...new Set(data.map(e => e.category))].sort();

                    let countryHtml = '<option value="">Filter by Country</option>';
                    countries.forEach(country => {
                        const selected = country === selectedCountry ? 'selected' : '';
                        countryHtml += `<option value="${country}" ${selected}>${country}</option>`;
                    });
                    document.getElementById('countryFilter').innerHTML = countryHtml;

                    let categoryHtml = '<option value="">Filter by Category</option>';
                    categories.forEach(category => {
                        const selected = category === selectedCategory ? 'selected' : '';
                        categoryHtml += `<option value="${category}" ${selected}>${category}</option>`;
                    });
                    document.getElementById('categoryFilter').innerHTML = categoryHtml;
                });
        }

        function openEditModal(id, name, country, category, website) {
            currentEditId = id;
            document.getElementById('editNameInput').value = name;
            document.getElementById('editCountryInput').value = country;
            document.getElementById('editCategoryInput').value = category;
            document.getElementById('editWebsiteInput').value = website;
            new bootstrap.Modal(document.getElementById('editExhibitorModal')).show();
        }

        function deleteExhibitor(id) {
            if (!confirm('Are you sure you want to delete this exhibitor?')) return;
            fetch(`/api/exhibitors/${id}`, { method: 'DELETE' })
                .then(response => response.json())
                .then(data => {
                    showAlert('✓ Exhibitor has been deleted successfully!', 'success');
                    loadExhibitors();
                })
                .catch(error => {
                    showAlert('Error deleting exhibitor. Please try again.', 'danger');
                });
        }

        document.getElementById('addBtn').addEventListener('click', () => {
            const nameInput = document.getElementById('nameInput');
            const countryInput = document.getElementById('countryInput');
            const categoryInput = document.getElementById('categoryInput');
            const websiteInput = document.getElementById('websiteInput');
            const websiteValue = websiteInput.value.trim();

            let isValid = true;

            if (!nameInput.value.trim()) {
                nameInput.classList.add('is-invalid');
                isValid = false;
            } else {
                nameInput.classList.remove('is-invalid');
            }

            if (!countryInput.value.trim()) {
                countryInput.classList.add('is-invalid');
                isValid = false;
            } else {
                countryInput.classList.remove('is-invalid');
            }

            if (!categoryInput.value.trim()) {
                categoryInput.classList.add('is-invalid');
                isValid = false;
            } else {
                categoryInput.classList.remove('is-invalid');
            }

            if (websiteValue && !isValidUrl(formatWebsiteUrl(websiteValue))) {
                websiteInput.classList.add('is-invalid');
                isValid = false;
            } else {
                websiteInput.classList.remove('is-invalid');
            }

            if (!isValid) return;

            const website = formatWebsiteUrl(websiteValue);

            fetch('/api/exhibitors', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    name: nameInput.value.trim(), 
                    country: countryInput.value.trim(), 
                    category: categoryInput.value.trim(), 
                    website 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.message && data.message.includes('already exists')) {
                    showAlert('Error: ' + data.message, 'danger');
                    return;
                }
                nameInput.value = '';
                countryInput.value = '';
                categoryInput.value = '';
                document.getElementById('websiteInput').value = '';
                nameInput.classList.remove('is-invalid');
                countryInput.classList.remove('is-invalid');
                categoryInput.classList.remove('is-invalid');
                websiteInput.classList.remove('is-invalid');
                bootstrap.Modal.getInstance(document.getElementById('addExhibitorModal')).hide();
                showAlert(`✓ "${data.name}" has been added successfully!`, 'success');
                loadExhibitors();
            })
            .catch(error => {
                showAlert('Error adding exhibitor. Please try again.', 'danger');
            });
        });

        document.getElementById('editBtn').addEventListener('click', () => {
            const nameInput = document.getElementById('editNameInput');
            const countryInput = document.getElementById('editCountryInput');
            const categoryInput = document.getElementById('editCategoryInput');
            const websiteInput = document.getElementById('editWebsiteInput');
            const websiteValue = websiteInput.value.trim();

            let isValid = true;

            if (!nameInput.value.trim()) {
                nameInput.classList.add('is-invalid');
                isValid = false;
            } else {
                nameInput.classList.remove('is-invalid');
            }

            if (!countryInput.value.trim()) {
                countryInput.classList.add('is-invalid');
                isValid = false;
            } else {
                countryInput.classList.remove('is-invalid');
            }

            if (!categoryInput.value.trim()) {
                categoryInput.classList.add('is-invalid');
                isValid = false;
            } else {
                categoryInput.classList.remove('is-invalid');
            }

            if (websiteValue && !isValidUrl(formatWebsiteUrl(websiteValue))) {
                websiteInput.classList.add('is-invalid');
                isValid = false;
            } else {
                websiteInput.classList.remove('is-invalid');
            }

            if (!isValid) return;

            const website = formatWebsiteUrl(websiteValue);

            fetch(`/api/exhibitors/${currentEditId}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    name: nameInput.value.trim(), 
                    country: countryInput.value.trim(), 
                    category: categoryInput.value.trim(), 
                    website 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.message && data.message.includes('already exists')) {
                    showAlert('Error: ' + data.message, 'danger');
                    return;
                }
                bootstrap.Modal.getInstance(document.getElementById('editExhibitorModal')).hide();
                showAlert(`✓ "${data.name}" has been updated successfully!`, 'success');
                loadExhibitors();
            })
            .catch(error => {
                showAlert('Error updating exhibitor. Please try again.', 'danger');
            });
        });

        document.getElementById('searchInput').addEventListener('keyup', () => {
            const search = document.getElementById('searchInput').value;
            const country = document.getElementById('countryFilter').value;
            const category = document.getElementById('categoryFilter').value;
            loadExhibitors(search, country, category);
        });

        document.getElementById('countryFilter').addEventListener('change', () => {
            const search = document.getElementById('searchInput').value;
            const country = document.getElementById('countryFilter').value;
            const category = document.getElementById('categoryFilter').value;
            document.getElementById('clearCountryBtn').style.display = country ? 'block' : 'none';
            loadExhibitors(search, country, category);
        });

        document.getElementById('categoryFilter').addEventListener('change', () => {
            const search = document.getElementById('searchInput').value;
            const country = document.getElementById('countryFilter').value;
            const category = document.getElementById('categoryFilter').value;
            document.getElementById('clearCategoryBtn').style.display = category ? 'block' : 'none';
            loadExhibitors(search, country, category);
        });

        document.getElementById('clearCountryBtn').addEventListener('click', () => {
            document.getElementById('countryFilter').value = '';
            document.getElementById('clearCountryBtn').style.display = 'none';
            const search = document.getElementById('searchInput').value;
            const country = '';
            const category = document.getElementById('categoryFilter').value;
            loadExhibitors(search, country, category);
        });

        document.getElementById('clearCategoryBtn').addEventListener('click', () => {
            document.getElementById('categoryFilter').value = '';
            document.getElementById('clearCategoryBtn').style.display = 'none';
            const search = document.getElementById('searchInput').value;
            const country = document.getElementById('countryFilter').value;
            const category = '';
            loadExhibitors(search, country, category);
        });

        document.getElementById('perPageSelect').addEventListener('change', () => {
            currentPerPage = parseInt(document.getElementById('perPageSelect').value);
            currentPage = 1;
            renderTable();
        });

        loadExhibitors();
    </script>
</body>
</html>
