<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Explorer Under Construction</title>
<!-- Use Tailwind CSS for quick styling if available, otherwise pure CSS -->
<script src="https://www.google.com/search?q=https://cdn.tailwindcss.com"></script>
<style>
body {
font-family: 'Inter', sans-serif;
background-color: #f7f7f7;
display: flex;
justify-content: center;
align-items: center;
min-height: 100vh;
color: #1a202c;
}
.container {
max-width: 600px;
padding: 3rem;
background: white;
border-radius: 12px;
box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
text-align: center;
}
.icon {
font-size: 4rem;
color: #f59e0b; /* Yellow/Orange */
margin-bottom: 1rem;
}
h1 {
font-size: 2.5rem;
font-weight: 700;
margin-bottom: 0.5rem;
}
p {
font-size: 1.125rem;
color: #4a5568;
margin-bottom: 1.5rem;
}
.button {
display: inline-block;
padding: 0.75rem 1.5rem;
background-color: #3b82f6;
color: white;
border-radius: 8px;
text-decoration: none;
font-weight: 600;
transition: background-color 0.3s;
}
.button:hover {
background-color: #2563eb;
}
</style>
</head>
<body>
<div class="container">
<div class="icon">🚧</div> <!-- Construction emoji icon -->
<h1>Block Explorer Under Construction</h1>
<!--
The following variable $message is automatically passed by Laravel when using the 'down --message' flag.
-->
<p>{{ $message ?? 'Our digital hammers are swinging as we build the best Bitcoin block explorer. Check back soon!' }}</p>

</div>
</body>
</html>