<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSSN Al-Qalam University Katsina</title>
    <link rel="stylesheet" href="../assets/css/tailwind.css">
    <script src="../assets/js/main.js" defer></script>
</head>
<body class="bg-gray-50 text-gray-900">
    <header class="bg-green-800 text-white p-4 shadow">
        <div class="container mx-auto flex flex-col gap-4 lg:flex-row lg:justify-between lg:items-center">
            <h1 class="text-2xl font-bold">MSSN Al-Qalam University Katsina</h1>
            <nav class="flex flex-wrap gap-3 items-center">
                <a href="#about" class="hover:underline">About</a>
                <a href="#mission" class="hover:underline">Mission & Vision</a>
                <a href="#leadership" class="hover:underline">Leadership</a>
                <a href="#announcements" class="hover:underline">Announcements</a>
                <a href="#activities" class="hover:underline">Activities</a>
                <a href="../auth/login.php" class="bg-white text-green-800 px-3 py-1 rounded shadow hover:bg-green-100">Login</a>
                <a href="../auth/register.php" class="bg-yellow-400 text-green-900 px-3 py-1 rounded shadow hover:bg-yellow-300">Register</a>
            </nav>
        </div>
    </header>

    <section class="bg-green-700 text-white py-16 text-center">
        <h2 class="text-4xl font-bold mb-4">Welcome to MSSN Activity Management System</h2>
        <p class="mb-6">Centralizing activities, resources, and communication for the Muslim Students' Society of Nigeria, Al-Qalam University Katsina.</p>
        <a href="../auth/register.php" class="bg-yellow-400 text-green-900 px-6 py-3 rounded font-semibold shadow hover:bg-yellow-300">Get Started</a>
    </section>

    <section id="about" class="container mx-auto py-12">
        <h3 class="text-2xl font-bold mb-2">About MSSN</h3>
        <p class="mb-4">The Muslim Students' Society of Nigeria (MSSN) at Al-Qalam University Katsina is dedicated to fostering Islamic values, unity, and academic excellence among students.</p>
    </section>

    <section id="mission" class="bg-gray-100 py-12">
        <div class="container mx-auto">
            <h3 class="text-2xl font-bold mb-2">Mission & Vision</h3>
            <p class="mb-2 font-semibold">Mission:</p>
            <p class="mb-4">To promote Islamic knowledge, brotherhood, and leadership among students.</p>
            <p class="mb-2 font-semibold">Vision:</p>
            <p>To be a model Islamic student organization recognized for excellence in character, learning, and service.</p>
        </div>
    </section>

    <section id="leadership" class="container mx-auto py-12">
        <h3 class="text-2xl font-bold mb-2">Leadership</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-4 rounded shadow">
                <h4 class="font-bold">President</h4>
                <p>Placeholder Name</p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h4 class="font-bold">Vice President</h4>
                <p>Placeholder Name</p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h4 class="font-bold">Secretary</h4>
                <p>Placeholder Name</p>
            </div>
        </div>
    </section>

    <section id="announcements" class="bg-gray-100 py-12">
        <div class="container mx-auto">
            <h3 class="text-2xl font-bold mb-2">Latest Announcements</h3>
            <div id="announcements-list" class="space-y-4">
                <div class="bg-white p-4 rounded shadow text-sm text-gray-500">Loading announcements...</div>
            </div>
        </div>
    </section>

    <section id="activities" class="container mx-auto py-12">
        <h3 class="text-2xl font-bold mb-2">Upcoming Activities</h3>
        <div id="activities-list" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-4 rounded shadow text-sm text-gray-500">Loading activities...</div>
        </div>
    </section>

    <footer class="bg-green-800 text-white text-center py-4 mt-8">
        &copy; 2026 MSSN Al-Qalam University Katsina. All rights reserved.
    </footer>
</body>
</html>
