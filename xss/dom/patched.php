<!DOCTYPE html>

<h1 style="color: azure;">SEARCH BAR</h1>

<body style="background-color:#202020;">
    <form>
        <input type="text" placeholder="Search for image..." name="search">
        <button type="submit" class="button">Search</button>  
    </form>
    <br>
    <div id="search-results"></div>

    <script>
        
        function htmlEncode(str) {
            return str.replace(/&/g, '&amp;')
                     .replace(/</g, '&lt;')
                     .replace(/>/g, '&gt;')
                     .replace(/"/g, '&quot;')
                     .replace(/'/g, '&#39;');
        }

        function sanitizeInput(input) {
            const whitelist = ['car','tree','gp'];

            if (whitelist.includes(input.toLowerCase())) {
                return input;
            } else {   
                input = 'incorrect';
                return input;
            }
        }

        function trackSearch(query) {
            const resultsDiv = document.getElementById('search-results');
            const img = document.createElement('img');
            const encodedQuery = htmlEncode(query);
            img.src = '/xss/dom/' + encodedQuery + '.jpg';
            resultsDiv.appendChild(img);
        }
        
        var query = (new URLSearchParams(window.location.search)).get('search');
        if(query) {
            var sanitized = sanitizeInput(query);
            var encoded = encodeURIComponent(sanitized)
            trackSearch(encoded);
        }
    </script>

</body> 