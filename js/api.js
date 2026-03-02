/**
 * Cental Car Rental - JavaScript API Module
 * Pure function interface for backend communication
 */

const API = (function() {
    'use strict';

    // Configuration
    const API_BASE = '';

    /**
     * Make API request
     * @param {string} url - API endpoint URL
     * @param {object} options - Fetch options
     * @returns {Promise} - Promise resolving to JSON response
     */
    async function request(url, options = {}) {
        const defaultOptions = {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
        };

        const config = { ...defaultOptions, ...options };

        try {
            const response = await fetch(url, config);
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('API Error:', error);
            return {
                success: false,
                message: 'Network error. Please check your connection and try again.',
                error: error.message
            };
        }
    }

    /**
     * Convert FormData to URL-encoded string
     * @param {FormData} formData
     * @returns {string}
     */
    function formDataToString(formData) {
        const params = new URLSearchParams();
        for (const [key, value] of formData.entries()) {
            params.append(key, value);
        }
        return params.toString();
    }

    // ============ Contact API ============

    /**
     * Submit contact form
     * @param {object} data - Contact form data {name, email, subject, message}
     * @returns {Promise} - API response
     */
    async function submitContact(data) {
        const formData = new FormData();
        formData.append('name', data.name || '');
        formData.append('email', data.email || '');
        formData.append('subject', data.subject || '');
        formData.append('message', data.message || '');

        return request(`${API_BASE}api/contact.php`, {
            method: 'POST',
            body: formDataToString(formData),
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        });
    }

    // ============ Booking API ============

    /**
     * Submit booking form
     * @param {object} data - Booking form data
     * @returns {Promise} - API response
     */
    async function submitBooking(data) {
        const formData = new FormData();
        formData.append('car_type', data.car_type || '');
        formData.append('pickup_location', data.pickup_location || '');
        formData.append('dropoff_location', data.dropoff_location || '');
        formData.append('pickup_date', data.pickup_date || '');
        formData.append('pickup_time', data.pickup_time || '');
        formData.append('dropoff_date', data.dropoff_date || '');
        formData.append('dropoff_time', data.dropoff_time || '');
        formData.append('name', data.name || '');
        formData.append('email', data.email || '');
        formData.append('phone', data.phone || '');

        return request(`${API_BASE}api/booking.php`, {
            method: 'POST',
            body: formDataToString(formData),
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        });
    }

    // ============ Cars API ============

    /**
     * Get all cars
     * @returns {Promise} - API response with cars array
     */
    async function getCars() {
        return request(`${API_BASE}api/cars.php?action=list`, {
            method: 'GET'
        });
    }

    /**
     * Get car by ID
     * @param {number} id - Car ID
     * @returns {Promise} - API response with car object
     */
    async function getCar(id) {
        return request(`${API_BASE}api/cars.php?action=get&id=${id}`, {
            method: 'GET'
        });
    }

    /**
     * Add new car
     * @param {object} data - Car data
     * @returns {Promise} - API response
     */
    async function addCar(data) {
        const formData = new FormData();
        Object.keys(data).forEach(key => {
            formData.append(key, data[key]);
        });

        return request(`${API_BASE}api/cars.php?action=add`, {
            method: 'POST',
            body: formDataToString(formData),
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        });
    }

    /**
     * Update car
     * @param {object} data - Car data including id
     * @returns {Promise} - API response
     */
    async function updateCar(data) {
        const formData = new FormData();
        Object.keys(data).forEach(key => {
            formData.append(key, data[key]);
        });

        return request(`${API_BASE}api/cars.php?action=update`, {
            method: 'POST',
            body: formDataToString(formData),
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        });
    }

    /**
     * Delete car
     * @param {number} id - Car ID
     * @returns {Promise} - API response
     */
    async function deleteCar(id) {
        const formData = new FormData();
        formData.append('id', id);

        return request(`${API_BASE}api/cars.php?action=delete`, {
            method: 'POST',
            body: formDataToString(formData),
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        });
    }

    // ============ UI Helper Functions ============

    /**
     * Show response message in UI
     * @param {string} elementId - ID of message element
     * @param {boolean} success - Whether request was successful
     * @param {string} message - Message to display
     */
    function showMessage(elementId, success, message) {
        const element = document.getElementById(elementId);
        if (!element) return;

        element.className = success ? 'alert alert-success' : 'alert alert-danger';
        element.textContent = message;
        element.style.display = 'block';

        // Auto-hide after 5 seconds
        setTimeout(() => {
            element.style.display = 'none';
        }, 5000);
    }

    /**
     * Handle form submission with API
     * @param {HTMLFormElement} form - Form element
     * @param {Function} apiFunction - API function to call
     * @param {string} responseElementId - ID of response message element
     * @param {Function} onSuccess - Optional callback on success
     */
    async function handleFormSubmit(form, apiFunction, responseElementId, onSuccess) {
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.textContent : 'Submit';

        // Disable button
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
        }

        // Get form data
        const formData = {};
        const elements = form.elements;
        for (let i = 0; i < elements.length; i++) {
            const el = elements[i];
            if (el.name && !el.disabled) {
                if (el.type === 'checkbox') {
                    formData[el.name] = el.checked;
                } else if (el.type !== 'file') {
                    formData[el.name] = el.value;
                }
            }
        }

        // Call API
        const response = await apiFunction(formData);

        // Show message
        showMessage(responseElementId, response.success, response.message);

        // Handle success
        if (response.success && onSuccess) {
            onSuccess(response);
        }

        // Re-enable button
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }

        return response;
    }

    /**
     * Render car card HTML
     * @param {object} car - Car object from API
     * @returns {string} - HTML string
     */
    function renderCarCard(car) {
        const price = car.price || 0;
        const priceKes = Math.round(price * 150); // Assuming exchange rate

        return `
            <div class="categories-item p-4">
                <div class="categories-item-inner">
                    <div class="categories-img rounded-top">
                        <img src="${car.image || 'img/car-1.png'}" class="img-fluid w-100 rounded-top" alt="${car.name}">
                    </div>
                    <div class="categories-content rounded-bottom p-4">
                        <h4>${car.name}</h4>
                        <div class="categories-review mb-4">
                            <div class="me-3">${car.review || '4.5'} Review</div>
                            <div class="d-flex justify-content-center text-secondary">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star text-body"></i>
                            </div>
                        </div>
                        <div class="mb-4">
                            <h4 class="bg-white text-primary rounded-pill py-2 px-4 mb-0 price" data-usd="${price}">
                                $${price.toFixed(2)}/Day <small class="kes text-muted">| KSh ${priceKes.toLocaleString()}</small>
                            </h4>
                        </div>
                        <div class="row gy-2 gx-0 text-center mb-4">
                            <div class="col-4 border-end border-white">
                                <i class="fa fa-users text-dark"></i> <span class="text-body ms-1">${car.seats || 4} Seat</span>
                            </div>
                            <div class="col-4 border-end border-white">
                                <i class="fa fa-car text-dark"></i> <span class="text-body ms-1">${car.transmission || 'AT/MT'}</span>
                            </div>
                            <div class="col-4">
                                <i class="fa fa-gas-pump text-dark"></i> <span class="text-body ms-1">${car.fuel || 'Petrol'}</span>
                            </div>
                            <div class="col-4 border-end border-white">
                                <i class="fa fa-car text-dark"></i> <span class="text-body ms-1">${car.year || '2015'}</span>
                            </div>
                            <div class="col-4 border-end border-white">
                                <i class="fa fa-cogs text-dark"></i> <span class="text-body ms-1">${car.transmission || 'AUTO'}</span>
                            </div>
                            <div class="col-4">
                                <i class="fa fa-road text-dark"></i> <span class="text-body ms-1">${car.mileage || '0'}K</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3" 
                           onclick="handleBookNow('${car.name}'); return false;">Book Now</a>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Load and render cars into container
     * @param {string} containerId - ID of container element
     * @param {string} loadingId - ID of loading element (optional)
     */
    async function loadCars(containerId, loadingId) {
        const container = document.getElementById(containerId);
        const loading = loadingId ? document.getElementById(loadingId) : null;

        if (!container) {
            console.error('Container not found:', containerId);
            return;
        }

        if (loading) {
            loading.style.display = 'block';
        }

        try {
            const response = await getCars();

            if (loading) {
                loading.style.display = 'none';
            }

            if (response.success && response.cars && response.cars.length > 0) {
                container.innerHTML = response.cars.map(car => renderCarCard(car)).join('');
            } else {
                container.innerHTML = '<p class="text-center">No cars available at the moment.</p>';
            }
        } catch (error) {
            console.error('Error loading cars:', error);
            if (loading) {
                loading.style.display = 'none';
            }
            container.innerHTML = '<p class="text-center text-danger">Error loading cars. Please try again later.</p>';
        }
    }

    // Public API
    return {
        // Contact
        submitContact,

        // Booking
        submitBooking,

        // Cars
        getCars,
        getCar,
        addCar,
        updateCar,
        deleteCar,

        // UI Helpers
        showMessage,
        handleFormSubmit,
        renderCarCard,
        loadCars
    };
})();

// Global function for book now buttons
function handleBookNow(carName) {
    // If on home page, set the car type in the booking form
    const carTypeSelect = document.querySelector('select[name="car_type"]');
    if (carTypeSelect && carTypeSelect.options) {
        // Try to find matching option
        let found = false;
        for (let i = 0; i < carTypeSelect.options.length; i++) {
            if (carTypeSelect.options[i].text.includes(carName) || 
                carTypeSelect.options[i].value.includes(carName)) {
                carTypeSelect.selectedIndex = i;
                found = true;
                break;
            }
        }
        // If not found, just select first option
        if (!found && carTypeSelect.options.length > 0) {
            carTypeSelect.selectedIndex = 0;
        }
    }
    
    // Scroll to booking form
    const bookingForm = document.querySelector('form');
    if (bookingForm) {
        bookingForm.scrollIntoView({ behavior: 'smooth' });
    }
}

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = API;
}
