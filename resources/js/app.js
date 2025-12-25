import './bootstrap';
if (document.getElementById('productCarousel')) {
    let carouselElement = document.getElementById('productCarousel');
    let productCarousel = new bootstrap.Carousel(carouselElement);

    let startX = null;
    carouselElement.addEventListener('touchstart', function (e) {
        startX = e.touches[0].clientX;
    });
    carouselElement.addEventListener('touchmove', function (e) {
        if (!startX) return;
        let diffX = e.touches[0].clientX - startX;
        if (Math.abs(diffX) > 50) {
            if (diffX > 0) {
                productCarousel.prev();
            } else {
                productCarousel.next();
            }
            startX = null;
        }
    });
    carouselElement.addEventListener('touchend', function () {
        startX = null;
    });
}

function mainScroll() {
    const categories = document.querySelectorAll('.category');
    const productsContainer = document.getElementById('products-container');
    const products = productsContainer.querySelectorAll('.element-list');
    const scrollContainer = document.querySelector('.scroll-container');
    const stickyFilter = document.querySelector('.sticky-filter');

    let activeCategoryId = null;

    // Функция для показа всех товаров
    function showAllProducts() {
        products.forEach(product => {
            product.style.display = '';
        });
    }

    // Функция фильтрации товаров по категории
    function filterProductsByCategory(categoryId) {
        products.forEach(product => {
            const productCategoryId = product.getAttribute('data-category-id');
            product.style.display = categoryId === productCategoryId ? '' : 'none';
        });
    }

    // Обработчик клика по категории
    function handleCategoryClick(category) {
        const categoryId = category.getAttribute('data-category-id');

        if (activeCategoryId === categoryId) {
            categories.forEach(cat => cat.classList.remove('active'));
            activeCategoryId = null;
            showAllProducts();
        } else {
            categories.forEach(cat => cat.classList.remove('active'));
            category.classList.add('active');
            activeCategoryId = categoryId;
            filterProductsByCategory(categoryId);
        }
    }

    // Делегирование событий для категорий
    if (categories.length > 0) {
        categories.forEach(category => {
            category.addEventListener('click', () => {
                handleCategoryClick(category);
            });
        });
    }

    // Логика для sticky-фильтра с тенью при скролле
    function initStickyFilter() {
        if (!stickyFilter) return;

        const observer = new IntersectionObserver(
            ([e]) => {
                stickyFilter.classList.toggle('sticky-shadow', e.intersectionRatio < 1);
            },
            { threshold: [1] }
        );

        observer.observe(stickyFilter);
    }

    // Инициализация sticky-фильтра
    initStickyFilter();

    if (scrollContainer) {
        let isDown = false;
        let startX;
        let scrollLeft;

        // Mouse events
        const handleMouseDown = (e) => {
            isDown = true;
            scrollContainer.classList.add('active');
            startX = e.pageX - scrollContainer.offsetLeft;
            scrollLeft = scrollContainer.scrollLeft;
        };

        const handleMouseLeave = () => {
            isDown = false;
            scrollContainer.classList.remove('active');
        };

        const handleMouseUp = () => {
            isDown = false;
            scrollContainer.classList.remove('active');
        };

        const handleMouseMove = (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - scrollContainer.offsetLeft;
            const walk = (x - startX) * 2;
            scrollContainer.scrollLeft = scrollLeft - walk;
        };

        // Touch events for mobile
        const handleTouchStart = (e) => {
            isDown = true;
            scrollContainer.classList.add('active');
            startX = e.touches[0].pageX - scrollContainer.offsetLeft;
            scrollLeft = scrollContainer.scrollLeft;
        };

        const handleTouchEnd = () => {
            isDown = false;
            scrollContainer.classList.remove('active');
        };

        const handleTouchMove = (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.touches[0].pageX - scrollContainer.offsetLeft;
            const walk = (x - startX) * 2;
            scrollContainer.scrollLeft = scrollLeft - walk;
        };

        // Add event listeners
        scrollContainer.addEventListener('mousedown', handleMouseDown);
        scrollContainer.addEventListener('mouseleave', handleMouseLeave);
        scrollContainer.addEventListener('mouseup', handleMouseUp);
        scrollContainer.addEventListener('mousemove', handleMouseMove);

        // Touch events
        scrollContainer.addEventListener('touchstart', handleTouchStart);
        scrollContainer.addEventListener('touchend', handleTouchEnd);
        scrollContainer.addEventListener('touchmove', handleTouchMove);

        // Prevent default behavior on touch devices to avoid scrolling the page
        scrollContainer.addEventListener('touchmove', (e) => {
            if (isDown) {
                e.preventDefault();
            }
        }, { passive: false });
    }
}

document.addEventListener('DOMContentLoaded', mainScroll);

document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        if (e.target.closest('.pagination-wrapper a')) {
            e.preventDefault();
            const link = e.target.closest('.pagination-wrapper a');
            const url = link.getAttribute('href');
    
            if (url) {
                const urlObj = new URL(url, window.location.origin);
                const page = urlObj.searchParams.get('page');
                const currentParams = new URLSearchParams(window.location.search);
                currentParams.delete('page');
                currentParams.set('page', page);
                
                const container = link.closest('.pagination-wrapper').parentElement;
                const containerId = container.id;
    
                if (containerId === 'activities-container') {
                    const activitiesUrl = `/account/activities/ajax?${currentParams.toString()}`;
                    loadActivitiesPage(activitiesUrl);
                } else if (containerId === 'achievements-container') {
                    const achievementsUrl = `/account/achievements/ajax?${currentParams.toString()}`;
                    loadAchievementsPage(achievementsUrl);
                }
            }
        }
    });

    function loadContentPage(url, containerId) {
        const container = document.getElementById(containerId);

        if (!container) {
            return;
        }

        container.innerHTML = '<div style="text-align: center; padding: 20px;"><div>Загрузка...</div></div>';

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON');
            }

            return response.json();
        })
        .then(data => {
            if (data.html) {
                container.innerHTML = data.html;
            } else if (data.error) {
                container.innerHTML = '<div style="text-align: center; padding: 20px; color: #666;"><p>Ошибка сервера: ' + data.error + '</p></div>';
            } else {
                container.innerHTML = '<div style="text-align: center; padding: 20px; color: #666;"><p>Ошибка загрузки данных</p></div>';
            }
        })
        .catch(error => {
            container.innerHTML = '<div style="text-align: center; padding: 20px; color: #666;"><p>Ошибка загрузки данных</p></div>';
        });
    }

    function loadActivitiesPage(url) {
        loadContentPage(url, 'activities-container');
    }

    function loadAchievementsPage(url) {
        loadContentPage(url, 'achievements-container');
    }
});
