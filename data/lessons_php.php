<?php
/**
 * lessons_php.php
 * ----------------------------------------------------------------------
 * Returns an ordered array of PHP lesson records, same shape as
 * lessons_python.php. Code samples use nowdoc (<<<'CODE') so the literal
 * $variables and <?php tags inside the sample text are never executed
 * or interpolated by this file's own PHP parser.
 * ----------------------------------------------------------------------
 */

return [
    [
        'id' => 'what-is-php', 'num' => 1, 'ext' => 'php', 'title' => 'What PHP Is',
        'explanation' => '<p>PHP (PHP: Hypertext Preprocessor) is a server-side scripting language built specifically for web development. Code runs on the server, and the result — usually HTML — is what gets sent to the visitor\'s browser.</p><p>It powers a huge share of the web, including platforms like WordPress, and is often praised for being easy to start with while still scaling to large applications.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            echo "PHP powers a huge portion of the web!";
            ?>
            CODE,
            'desc' => 'The code between <code>&lt;?php</code> and <code>?&gt;</code> runs on the server; <code>echo</code> sends the text out as part of the page\'s response.',
        ]],
        'exercise' => 'No coding required: search online and name three websites, CMS platforms, or frameworks built with PHP.',
    ],
    [
        'id' => 'installing-php', 'num' => 2, 'ext' => 'php', 'title' => 'Installing PHP',
        'explanation' => '<p>You can install PHP directly from <code>php.net</code>, or use a bundled stack like XAMPP or MAMP, which includes PHP, a web server, and MySQL together — handy for beginners. Once installed, verify it from your terminal.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            php -v
            CODE,
            'desc' => 'This prints the installed PHP version, e.g. <code>PHP 8.3.6</code>, confirming PHP is installed and available on your command line.',
        ]],
        'exercise' => 'Install PHP (or a stack like XAMPP) and run <code>php -v</code> in your terminal. Write down the version you have.',
    ],
    [
        'id' => 'running-php', 'num' => 3, 'ext' => 'php', 'title' => 'Running PHP',
        'explanation' => '<p>PHP files end in <code>.php</code>. For quick local testing, PHP has a built-in development server you can start from any folder — no Apache or Nginx setup required. In production, PHP usually runs behind a real web server.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            php -S localhost:8000
            CODE,
            'desc' => 'This starts a lightweight server on port 8000 that serves <code>.php</code> files from the current folder — visit <code>http://localhost:8000</code> in your browser to see them.',
        ]],
        'exercise' => 'Create a file called <code>hello.php</code> with an <code>echo</code> statement in it, then run it using the built-in server above.',
    ],
    [
        'id' => 'php-syntax', 'num' => 4, 'ext' => 'php', 'title' => 'PHP Syntax',
        'explanation' => '<p>PHP code lives inside <code>&lt;?php ... ?&gt;</code> tags, often mixed directly into HTML files. Every statement ends with a semicolon. Variable names are case-sensitive (<code>$name</code> and <code>$Name</code> are different), but function and keyword names are not.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            $message = "PHP syntax basics";
            echo $message;
            ?>
            CODE,
            'desc' => 'A variable is assigned a string, then printed. Notice the semicolon ending each statement and the dollar sign starting the variable name.',
        ]],
        'exercise' => 'Write a short PHP snippet with two separate <code>echo</code> statements, each ending properly with a semicolon.',
    ],
    [
        'id' => 'variables', 'num' => 5, 'ext' => 'php', 'title' => 'Variables',
        'explanation' => '<p>PHP variables always start with a dollar sign (<code>$</code>) and don\'t need a declared type — PHP is dynamically typed, just like Python. You assign with <code>=</code> and can reassign a different type later if you want.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            $name = "Maya";
            $age = 17;
            echo $name . " is " . $age . " years old.";
            ?>
            CODE,
            'desc' => 'The <code>.</code> operator concatenates (joins) strings and variables together into a single sentence before printing it.',
        ]],
        'exercise' => 'Create variables for a favorite food and its price, then echo a full sentence using both.',
    ],
    [
        'id' => 'data-types', 'num' => 6, 'ext' => 'php', 'title' => 'Data Types',
        'explanation' => '<p>PHP\'s core types are <code>string</code>, <code>int</code>, <code>float</code>, <code>bool</code>, <code>array</code>, and <code>null</code>. Use <code>gettype()</code> to check a value\'s type, or <code>var_dump()</code> to see the type and value together.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            $a = 10;
            $b = 3.14;
            $c = "hello";
            $d = true;
            var_dump($a, $b, $c, $d);
            ?>
            CODE,
            'desc' => '<code>var_dump()</code> prints each value along with its detected type — <code>int</code>, <code>float</code>, <code>string</code>, and <code>bool</code>.',
        ]],
        'exercise' => 'Create one variable of each type above, and use <code>gettype()</code> on each to print its type as a string.',
    ],
    [
        'id' => 'operators', 'num' => 7, 'ext' => 'php', 'title' => 'Operators',
        'explanation' => '<p>Arithmetic operators (<code>+ - * / %</code>) do math; comparison operators (<code>== === != &gt; &lt;</code>) compare values (<code>===</code> also checks type); the <code>.</code> operator concatenates strings; <code>?:</code> is a compact "ternary" if/else.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            $x = 10;
            $y = 3;
            echo $x + $y, " ", $x - $y, " ", $x * $y, " ", $x / $y, " ", $x % $y;
            echo $x > $y ? "true" : "false";
            ?>
            CODE,
            'desc' => 'The first line prints results of five arithmetic operations. The second uses a ternary expression to print "true" or "false" depending on the comparison.',
        ]],
        'exercise' => 'Calculate and echo the area of a rectangle using variables for width and height.',
    ],
    [
        'id' => 'echo-output', 'num' => 8, 'ext' => 'php', 'title' => 'Echo and Output',
        'explanation' => '<p><code>echo</code> and <code>print</code> both output text; <code>echo</code> can take multiple comma-separated values and is slightly faster, while <code>print</code> always returns 1 and only takes one argument. <code>print_r()</code> is useful for inspecting arrays.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            echo "Hello, World!", "\n";
            print "Welcome to PHP";
            $arr = [1, 2, 3];
            print_r($arr);
            ?>
            CODE,
            'desc' => '<code>echo</code> prints two pieces joined together, <code>print</code> outputs a single string, and <code>print_r()</code> prints the array\'s structure and values.',
        ]],
        'exercise' => 'Use <code>echo</code> with commas to print three different values in a single statement.',
    ],
    [
        'id' => 'forms', 'num' => 9, 'ext' => 'php', 'title' => 'Forms',
        'explanation' => '<p>HTML <code>&lt;form&gt;</code> elements collect user input and send it to a PHP script named in the <code>action</code> attribute, using the <code>method</code> specified (usually <code>get</code> or <code>post</code>). Each input\'s <code>name</code> attribute becomes the key PHP uses to read its value.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <form method="post" action="process.php">
                <input type="text" name="username">
                <button type="submit">Send</button>
            </form>
            CODE,
            'desc' => 'When submitted, the text box\'s value is sent to <code>process.php</code> and becomes available there as <code>$_POST[\'username\']</code>.',
        ]],
        'exercise' => 'Build a form with a "favorite color" text input, and a separate PHP page that reads and echoes the submitted value back.',
    ],
    [
        'id' => 'get-post', 'num' => 10, 'ext' => 'php', 'title' => 'GET and POST',
        'explanation' => '<p><code>GET</code> sends data visibly in the URL (good for shareable links, searches); <code>POST</code> sends data in the request body (better for sensitive data or large submissions). PHP exposes them as the superglobal arrays <code>$_GET</code> and <code>$_POST</code>. Always check with <code>isset()</code> before reading a key that might not exist.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            if (isset($_GET['name'])) {
                echo "Hello, " . htmlspecialchars($_GET['name']);
            }
            ?>
            CODE,
            'desc' => 'Visiting <code>page.php?name=Sam</code> makes <code>$_GET[\'name\']</code> equal to <code>"Sam"</code>; <code>htmlspecialchars()</code> keeps the output safe to display.',
        ]],
        'exercise' => 'Create a link like <code>page.php?name=YourName</code> and write the PHP that reads it with <code>$_GET</code> and greets you.',
    ],
    [
        'id' => 'conditionals', 'num' => 11, 'ext' => 'php', 'title' => 'Conditionals',
        'explanation' => '<p><code>if</code>, <code>elseif</code>, and <code>else</code> branch your code based on conditions, just like most languages. A <code>switch</code> statement is a clean alternative when checking one value against many possibilities.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            $score = 85;
            if ($score >= 90) {
                echo "A";
            } elseif ($score >= 80) {
                echo "B";
            } else {
                echo "C";
            }
            ?>
            CODE,
            'desc' => 'PHP checks each condition in order and runs the first block that matches — here, <code>$score &gt;= 80</code> is true, so it prints "B".',
        ]],
        'exercise' => 'Write a conditional that checks whether a number is even or odd using the <code>%</code> operator.',
    ],
    [
        'id' => 'loops', 'num' => 12, 'ext' => 'php', 'title' => 'Loops',
        'explanation' => '<p>PHP has <code>for</code>, <code>while</code>, <code>do-while</code>, and <code>foreach</code> loops. <code>foreach</code> is the most common way to walk through an array without manually tracking an index.</p>',
        'examples' => [
            [
                'code' => <<<'CODE'
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    echo $i . " ";
                }
                ?>
                CODE,
                'desc' => 'The loop runs while <code>$i &lt;= 5</code>, printing 1 through 5, incrementing <code>$i</code> by one each pass.',
            ],
            [
                'code' => <<<'CODE'
                <?php
                $colors = ["red", "green", "blue"];
                foreach ($colors as $color) {
                    echo $color . "\n";
                }
                ?>
                CODE,
                'desc' => '<code>foreach</code> automatically visits every item in <code>$colors</code> one at a time, assigning it to <code>$color</code>.',
            ],
        ],
        'exercise' => 'Use a <code>while</code> loop to print the numbers 10 down to 1.',
    ],
    [
        'id' => 'functions', 'num' => 13, 'ext' => 'php', 'title' => 'Functions',
        'explanation' => '<p>Define a function with the <code>function</code> keyword, list its parameters (optionally with default values), and use <code>return</code> to send a result back to wherever it was called.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            function greet($name, $greeting = "Hello") {
                return "$greeting, $name!";
            }
            echo greet("Liam");
            echo greet("Noah", "Hey");
            ?>
            CODE,
            'desc' => 'The first call uses the default greeting "Hello"; the second supplies its own, showing how default parameter values make a function more flexible.',
        ]],
        'exercise' => 'Write a function called <code>larger</code> that takes two numbers and returns whichever one is bigger.',
    ],
    [
        'id' => 'arrays', 'num' => 14, 'ext' => 'php', 'title' => 'Arrays',
        'explanation' => '<p>An indexed array stores an ordered list of values, accessed by numeric position starting at 0. PHP has many built-in array functions, like <code>count()</code> to get the length and <code>array_sum()</code> to total numeric values.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            $fruits = ["apple", "banana", "cherry"];
            $fruits[] = "orange";
            echo $fruits[0] . " and " . count($fruits) . " total fruits";
            ?>
            CODE,
            'desc' => '<code>$fruits[] = "orange"</code> appends a new item to the end of the array; <code>count()</code> then reports the new total of 4.',
        ]],
        'exercise' => 'Create an array of 5 numbers and print their sum using <code>array_sum()</code>.',
    ],
    [
        'id' => 'associative-arrays', 'num' => 15, 'ext' => 'php', 'title' => 'Associative Arrays',
        'explanation' => '<p>An associative array uses named keys instead of numeric positions, written as <code>"key" =&gt; value</code> pairs. Loop over both the key and value at once with <code>foreach ($array as $key =&gt; $value)</code>.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            $student = ["name" => "Ella", "age" => 16, "grade" => "10th"];
            echo $student["name"];
            foreach ($student as $key => $value) {
                echo "$key: $value\n";
            }
            ?>
            CODE,
            'desc' => 'The value is first fetched by its key directly, then every key/value pair is printed using a <code>foreach</code> loop.',
        ]],
        'exercise' => 'Create an associative array describing a book (title, author, year) and print each field on its own line.',
    ],
    [
        'id' => 'sessions', 'num' => 16, 'ext' => 'php', 'title' => 'Sessions',
        'explanation' => '<p><code>session_start()</code> begins (or resumes) a session, letting you store data in the <code>$_SESSION</code> superglobal that persists across multiple page loads for the same visitor — perfect for logins or shopping carts. It must be called before any HTML output.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            session_start();
            $_SESSION['username'] = "guest";
            echo "Welcome, " . $_SESSION['username'];
            ?>
            CODE,
            'desc' => 'Once set, <code>$_SESSION[\'username\']</code> stays available on every later page the same visitor loads, until the session ends.',
        ]],
        'exercise' => 'Write a script that uses <code>$_SESSION</code> to count and display how many times a page has been visited.',
    ],
    [
        'id' => 'cookies', 'num' => 17, 'ext' => 'php', 'title' => 'Cookies',
        'explanation' => '<p>Cookies are small pieces of data stored in the visitor\'s browser rather than on the server, set with <code>setcookie()</code> and read through <code>$_COOKIE</code>. Unlike sessions, they can persist across browser restarts if given a future expiry time.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            setcookie("theme", "dark", time() + 3600);
            if (isset($_COOKIE['theme'])) {
                echo "Theme: " . $_COOKIE['theme'];
            }
            ?>
            CODE,
            'desc' => 'This sets a cookie named <code>theme</code> that expires in one hour (<code>time() + 3600</code> seconds), then reads it back on a later request.',
        ]],
        'exercise' => 'Set a cookie that stores a username for one day, then write the code to read it back and greet the user.',
    ],
    [
        'id' => 'file-handling', 'num' => 18, 'ext' => 'php', 'title' => 'File Handling',
        'explanation' => '<p>For simple cases, <code>file_put_contents()</code> and <code>file_get_contents()</code> write and read an entire file in one call. For more control, use <code>fopen()</code>, <code>fwrite()</code>/<code>fread()</code>, and <code>fclose()</code>.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            file_put_contents("notes.txt", "Hello, file!");
            $content = file_get_contents("notes.txt");
            echo $content;
            ?>
            CODE,
            'desc' => 'The first line writes text into <code>notes.txt</code> (creating it if needed); the second reads it straight back into a string and prints it.',
        ]],
        'exercise' => 'Write a script that appends your name to a file called <code>log.txt</code> each time it runs, using the <code>FILE_APPEND</code> flag.',
    ],
    [
        'id' => 'pdo-mysql', 'num' => 19, 'ext' => 'php', 'title' => 'Connecting to MySQL with PDO',
        'explanation' => '<p>PDO (PHP Data Objects) is a consistent way to talk to databases like MySQL. You connect with a DSN string and credentials, then use <strong>prepared statements</strong> (with <code>?</code> placeholders) instead of building SQL strings by hand — this is the standard defense against SQL injection.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            try {
                $pdo = new PDO("mysql:host=localhost;dbname=test", "root", "");
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([1]);
                $user = $stmt->fetch();
                print_r($user);
            } catch (PDOException $e) {
                echo "Connection failed: " . $e->getMessage();
            }
            ?>
            CODE,
            'desc' => 'A connection is opened, a query with a placeholder is prepared, and <code>execute([1])</code> safely fills in the value — the database engine, not string concatenation, handles escaping it.',
        ]],
        'exercise' => 'Without needing a live database, write the PDO code to insert a new row into a <code>messages</code> table using a prepared statement with placeholders.',
    ],
    [
        'id' => 'error-handling', 'num' => 20, 'ext' => 'php', 'title' => 'Error Handling',
        'explanation' => '<p>Wrap risky code in <code>try</code>/<code>catch</code> to handle exceptions gracefully instead of letting the script crash. Use <code>throw new Exception(...)</code> to raise your own errors with a helpful message when something goes wrong.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            function divide($a, $b) {
                if ($b === 0) {
                    throw new Exception("Cannot divide by zero");
                }
                return $a / $b;
            }
            try {
                echo divide(10, 0);
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
            }
            ?>
            CODE,
            'desc' => 'The function throws a custom exception instead of letting PHP fail silently or fatally; the <code>catch</code> block intercepts it and prints a friendly message.',
        ]],
        'exercise' => 'Write a script that checks if a file exists with <code>file_exists()</code> before reading it, throwing your own exception with a clear message if it does not.',
    ],
    [
        'id' => 'security-basics', 'num' => 21, 'ext' => 'php', 'title' => 'Security Basics',
        'explanation' => '<p>Three habits prevent most beginner security mistakes: use <strong>prepared statements</strong> (never paste user input directly into SQL) to stop SQL injection; run any user-supplied text through <strong>htmlspecialchars()</strong> before printing it back into HTML to stop XSS; and use <strong>password_hash()</strong>/<strong>password_verify()</strong> to store passwords — never as plain text.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            $hash = password_hash("mySecret123", PASSWORD_DEFAULT);
            if (password_verify("mySecret123", $hash)) {
                echo "Password is correct!";
            }
            echo htmlspecialchars("<script>alert('hi')</script>");
            ?>
            CODE,
            'desc' => '<code>password_hash()</code> turns the password into a secure, irreversible hash; <code>password_verify()</code> checks a plain-text guess against it. <code>htmlspecialchars()</code> turns dangerous tags into harmless text before display.',
        ]],
        'exercise' => 'Write code that hashes a password, then checks both a correct and an incorrect guess against it using <code>password_verify()</code>.',
    ],
    [
        'id' => 'best-practices', 'num' => 22, 'ext' => 'php', 'title' => 'Best Practices',
        'explanation' => '<p>Always validate and sanitize user input, use prepared statements for every database query, give variables and functions clear names, keep PHP logic separate from HTML presentation where possible, and turn detailed error display off (but logging on) in production.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            <?php
            // Risky: trusting raw input
            echo "Hello, " . $_GET['name'];

            // Better: escape before output
            echo "Hello, " . htmlspecialchars($_GET['name'] ?? '');
            ?>
            CODE,
            'desc' => 'The first version could let an attacker inject HTML or JavaScript through the URL. The second escapes the value and falls back to an empty string if it is missing.',
        ]],
        'exercise' => 'Revisit your "Forms" exercise and add <code>htmlspecialchars()</code> around the submitted value before echoing it back to the page.',
    ],
];
