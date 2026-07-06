function fetchSavedDateTime() {
    fetch('saved.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('saved-date-time-content').innerHTML = data;
        })
        .catch(error => console.error('Error fetching saved date and time:', error));
}

// Fetch saved date and time on page load
fetchSavedDateTime();
