<!DOCTYPE html>
<html>
<head>
    <title>DOM XSS Vulnerable Search</title>
</head>
<body style="background-color:#202020;">
    <h1 style="color: azure;">SEARCH BAR</h1>

    <form onsubmit="handleSearch(event)">
        <input type="text" id="searchInput" placeholder="Search for image..." name="search">
        <button type="submit" class="button">Search</button>  
    </form>
    <br>
    <div id="result"></div>

<script>
    function handleSearch(event) {
        event.preventDefault();
        var query = document.getElementById('searchInput').value;
        window.location.hash = query;
    }

    function trackSearch(query) {
        var resultDiv = document.getElementById('result');
        resultDiv.innerHTML = '<img src="/xss/dom/' + query + '.jpg">';
    }

    function handleHashChange() {
        var query = decodeURIComponent(window.location.hash.substring(1));
        if(query) {
            trackSearch(query);
        }
    }

    window.addEventListener('hashchange', handleHashChange);
    handleHashChange(); 
</script>

</body>
</html>