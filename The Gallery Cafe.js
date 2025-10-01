document.addEventListener('DOMContentLoaded', function() {
    const inputBox = document.getElementById('input_box');
    const resultBox = document.querySelector('.result_box');
    const searchButton = document.querySelector('.sea');

    // Example list of items to search through
    const items = [
        'African',
        'Arabic',
        'Beer',
        'Burger',
        'Cart',
        'Cocktails',
        'Cuisine',
        'Foreign',
        'French',
        'Italy',
        'Latin',
        'Drinks',
        'Offers',
        'Pizza',
        'Rice',
        'Wine'
    ];

    // Function to display search results
    function displayResults(results) {
        resultBox.innerHTML = ''; // Clear previous results

        if (results.length > 0) {
            const ol = document.createElement('ol');
            ol.className = 'ol'; // Apply the class for styling
            results.forEach(result => {
                const li = document.createElement('li');
                li.textContent = result;
                li.addEventListener('click', function() {
                    inputBox.value = result; // Set the input value to the selected item
                    hideResults(); // Hide results after selection
                });
                ol.appendChild(li);
            });
            resultBox.appendChild(ol);
        } else {
            resultBox.innerHTML = '<p>No results found</p>'; // Display message if no results
        }
    }

    // Function to hide results
    function hideResults() {
        resultBox.innerHTML = '';
    }

    // Event listener for input changes
    inputBox.addEventListener('input', function() {
        const query = inputBox.value.toLowerCase();
        if (query.trim() === '') {
            hideResults(); // Hide results if input is empty
        } else {
            const filteredItems = items.filter(item => item.toLowerCase().includes(query));
            displayResults(filteredItems);
        }
    });

    // Optional: Handle button click to perform the search
    searchButton.addEventListener('click', function() {
        const query = inputBox.value.toLowerCase();
        if (query.trim() === '') {
            hideResults(); // Hide results if input is empty
        } else {
            const filteredItems = items.filter(item => item.toLowerCase().includes(query));
            displayResults(filteredItems);
        }
    });

    // Hide results when clicking outside the search box
    document.addEventListener('click', function(event) {
        if (!searchButton.contains(event.target) && !inputBox.contains(event.target) && !resultBox.contains(event.target)) {
            hideResults();
        }
    });
});




/* for link search */

document.addEventListener('DOMContentLoaded', function() {
    const inputBox = document.getElementById('input_box');
    const resultBox = document.querySelector('.result_box');
    const searchButton = document.querySelector('.sea');

    // Example list of items with corresponding URLs
    const items = [
        { name: 'African', url: 'african.html' },
        { name: 'Arabic', url: 'arabic.html' },
        { name: 'Beer', url: 'beer.html' },
        { name: 'Burger', url: 'burger.html' },
        { name: 'Cart', url: 'Cart.html' },
        { name: 'Cocktails', url: 'cocktails.html' },
        { name: 'Cuisine', url: 'Food.html' },
        { name: 'Foreign', url: 'foreign.html' },
        { name: 'French', url: 'french.html' },
        { name: 'Italy', url: 'italy.html' },
        { name: 'Latin', url: 'latin.html' },
        { name: 'Drinks', url: 'Beverages.html' },
        { name: 'Offers', url: 'offers.html' },
        { name: 'Pizza', url: 'pizza.html' },
        { name: 'Rice', url: 'Rice.html' },
        { name: 'Wine', url: 'wine.html' }
    ];

    // Function to display search results
    function displayResults(results) {
        resultBox.innerHTML = ''; // Clear previous results

        if (results.length > 0) {
            const ol = document.createElement('ol');
            ol.className = 'ol'; // Apply the class for styling
            results.forEach(item => {
                const li = document.createElement('li');
                li.textContent = item.name;
                li.addEventListener('click', function() {
                    window.location.href = item.url; // Redirect to the item's URL
                });
                ol.appendChild(li);
            });
            resultBox.appendChild(ol);
        } else {
            resultBox.innerHTML = '<p>No results found</p>'; // Display message if no results
        }
    }

    // Function to hide results
    function hideResults() {
        resultBox.innerHTML = '';
    }

    // Event listener for input changes
    inputBox.addEventListener('input', function() {
        const query = inputBox.value.toLowerCase();
        if (query.trim() === '') {
            hideResults(); // Hide results if input is empty
        } else {
            const filteredItems = items.filter(item => item.name.toLowerCase().includes(query));
            displayResults(filteredItems);
        }
    });

    // Optional: Handle button click to perform the search
    searchButton.addEventListener('click', function() {
        console.log('Search button clicked'); // Debug statement
        const query = inputBox.value.toLowerCase();
        if (query.trim() === '') {
            hideResults(); // Hide results if input is empty
        } else {
            const filteredItems = items.filter(item => item.name.toLowerCase().includes(query));
            displayResults(filteredItems);
        }
    });

    // Hide results when clicking outside the search box
    document.addEventListener('click', function(event) {
        if (!searchButton.contains(event.target) && !inputBox.contains(event.target) && !resultBox.contains(event.target)) {
            hideResults();
        }
    });
});
