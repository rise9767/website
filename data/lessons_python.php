<?php
/**
 * lessons_python.php
 * ----------------------------------------------------------------------
 * Returns an ordered array of Python lesson records. Each record is
 * rendered by includes/functions.php::render_lesson(). Keep prose in
 * single-quoted strings (no $ interpolation needed) and code samples in
 * nowdoc blocks so literal $variables in the sample code are never
 * touched by the PHP parser.
 * ----------------------------------------------------------------------
 */

return [
    [
        'id' => 'what-is-python', 'num' => 1, 'ext' => 'py', 'title' => 'What Python Is',
        'explanation' => '<p>Python is a high-level, general-purpose programming language created by Guido van Rossum and first released in 1991. "High-level" means it reads close to plain English and handles a lot of technical detail (like memory management) for you.</p><p>It is used everywhere: web backends, data science and machine learning, automation scripts, games, and more. Its biggest selling points are readability and a huge standard library plus community of third-party packages.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            # Python can do a lot in very few lines.
            numbers = [1, 2, 3, 4, 5]
            total = sum(numbers)
            print("The total is", total)
            CODE,
            'desc' => 'A list of numbers is created, the built-in <code>sum()</code> function adds them up, and the result is printed — no extra setup required.',
        ]],
        'exercise' => 'No coding required for this one: search online for three companies or products that use Python, and write down what they use it for.',
    ],
    [
        'id' => 'installing-python', 'num' => 2, 'ext' => 'py', 'title' => 'Installing Python',
        'explanation' => '<p>Download the installer for your operating system from <code>python.org/downloads</code>. On Windows, tick "Add Python to PATH" during setup so you can run it from any terminal. macOS and Linux often ship with Python already, but it is worth installing the latest version yourself.</p><p>Once installed, you confirm it worked by checking the version from a terminal or command prompt.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            python --version
            # or, on macOS/Linux, sometimes:
            python3 --version
            CODE,
            'desc' => 'Both commands print the installed Python version, e.g. <code>Python 3.12.1</code>, confirming the installation worked and is reachable from your terminal.',
        ]],
        'exercise' => 'Open a terminal on your computer and run <code>python --version</code> (or <code>python3 --version</code>). Write down which version you have installed.',
    ],
    [
        'id' => 'first-program', 'num' => 3, 'ext' => 'py', 'title' => 'Running Your First Program',
        'explanation' => '<p>Python files end in <code>.py</code>. You can write code in a text editor and run the whole file with <code>python filename.py</code>, or experiment one line at a time in the interactive REPL by just typing <code>python</code> in your terminal.</p><p>The classic first program simply displays a message on the screen using the built-in <code>print()</code> function.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            print("Hello, World!")
            CODE,
            'desc' => 'The <code>print()</code> function writes whatever is inside the parentheses to the screen — here, the text <code>Hello, World!</code>.',
        ]],
        'exercise' => 'Create a file called <code>hello.py</code> that prints a greeting with your own name in it, then run it from your terminal.',
    ],
    [
        'id' => 'variables', 'num' => 4, 'ext' => 'py', 'title' => 'Variables',
        'explanation' => '<p>A variable is a name that points to a value stored in memory. Python is dynamically typed, so you never declare a type up front — you just assign a value with <code>=</code> and Python figures out the rest.</p><p>Variable names should start with a letter or underscore, contain no spaces, and be descriptive of what they hold.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            name = "Ava"
            age = 16
            print(name, age)
            CODE,
            'desc' => 'Two variables, <code>name</code> and <code>age</code>, are created and then printed together, separated automatically by a space.',
        ]],
        'exercise' => 'Create variables for your favorite color and the number of pets you have (or would like), then print a sentence using both.',
    ],
    [
        'id' => 'data-types', 'num' => 5, 'ext' => 'py', 'title' => 'Data Types',
        'explanation' => '<p>Every value in Python has a type. The basics are <code>int</code> (whole numbers), <code>float</code> (decimals), <code>str</code> (text), and <code>bool</code> (True/False). You can check any value\'s type with the built-in <code>type()</code> function.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            x = 5
            y = 3.14
            z = "Hello"
            is_active = True
            print(type(x), type(y), type(z), type(is_active))
            CODE,
            'desc' => 'Printing <code>type()</code> for each variable reveals <code>&lt;class \'int\'&gt;</code>, <code>&lt;class \'float\'&gt;</code>, <code>&lt;class \'str\'&gt;</code>, and <code>&lt;class \'bool\'&gt;</code> respectively.',
        ]],
        'exercise' => 'Create one variable of each type covered above and print <code>type()</code> for each to confirm what Python sees.',
    ],
    [
        'id' => 'operators', 'num' => 6, 'ext' => 'py', 'title' => 'Operators',
        'explanation' => '<p>Arithmetic operators (<code>+ - * / // % **</code>) do math; comparison operators (<code>== != &gt; &lt; &gt;= &lt;=</code>) compare values and return a boolean; logical operators (<code>and</code>, <code>or</code>, <code>not</code>) combine conditions.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            a = 10
            b = 3
            print(a + b, a - b, a * b, a / b, a // b, a % b, a ** b)
            print(a > b, a == b, a != b)
            CODE,
            'desc' => 'The first line shows addition, subtraction, multiplication, true division, floor division, remainder, and exponentiation. The second line shows comparisons evaluating to <code>True</code>/<code>False</code>.',
        ]],
        'exercise' => 'Using only operators, calculate and print the area of a rectangle with a width and height of your choice.',
    ],
    [
        'id' => 'user-input', 'num' => 7, 'ext' => 'py', 'title' => 'User Input',
        'explanation' => '<p>The <code>input()</code> function pauses the program and waits for the user to type something, always returning it as a string — so convert it with <code>int()</code> or <code>float()</code> if you need a number.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            name = input("What is your name? ")
            print("Hello, " + name + "!")

            age = int(input("How old are you? "))
            print("Next year you will be", age + 1)
            CODE,
            'desc' => 'The first prompt reads text directly. The second reads text too, but wraps it in <code>int()</code> so it can be used in arithmetic.',
        ]],
        'exercise' => 'Ask the user for two numbers using <code>input()</code>, convert them to <code>int</code>, and print their sum.',
    ],
    [
        'id' => 'printing-output', 'num' => 8, 'ext' => 'py', 'title' => 'Printing Output',
        'explanation' => '<p><code>print()</code> can take multiple values, a custom separator (<code>sep</code>), and a custom line ending (<code>end</code>). f-strings — strings prefixed with <code>f</code> — let you embed variables directly inside <code>{}</code>.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            name = "Sam"
            score = 95
            print(f"{name} scored {score} points")
            print("A", "B", "C", sep="-")
            CODE,
            'desc' => 'The f-string builds a sentence with both variables inline. The second <code>print()</code> joins three letters with hyphens instead of the default space.',
        ]],
        'exercise' => 'Use an f-string to print a sentence containing two variables of your choice.',
    ],
    [
        'id' => 'if-statements', 'num' => 9, 'ext' => 'py', 'title' => 'If Statements',
        'explanation' => '<p><code>if</code>, <code>elif</code>, and <code>else</code> let your program branch based on conditions. Python uses indentation (not braces) to mark which lines belong to which block — this is required, not just style.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            age = 18
            if age >= 18:
                print("You can vote")
            elif age >= 16:
                print("Almost there")
            else:
                print("Too young")
            CODE,
            'desc' => 'Python checks each condition top to bottom and runs the first matching block — here, <code>age &gt;= 18</code> is true, so it prints "You can vote".',
        ]],
        'exercise' => 'Write an if/elif/else chain that prints whether a number is positive, negative, or zero.',
    ],
    [
        'id' => 'loops', 'num' => 10, 'ext' => 'py', 'title' => 'Loops (for and while)',
        'explanation' => '<p>A <code>for</code> loop iterates over a sequence (like <code>range()</code> or a list) a known number of times. A <code>while</code> loop repeats as long as a condition stays true — useful when you don\'t know the count ahead of time. <code>break</code> exits a loop early; <code>continue</code> skips to the next iteration.</p>',
        'examples' => [
            [
                'code' => <<<'CODE'
                for i in range(5):
                    print(i)
                CODE,
                'desc' => '<code>range(5)</code> produces 0, 1, 2, 3, 4, so the loop prints each of those numbers on its own line.',
            ],
            [
                'code' => <<<'CODE'
                count = 0
                while count < 3:
                    print("Counting:", count)
                    count += 1
                CODE,
                'desc' => 'The loop keeps running and incrementing <code>count</code> until the condition <code>count &lt; 3</code> becomes false.',
            ],
        ],
        'exercise' => 'Use a <code>for</code> loop to print the numbers 1 through 10, then use a separate <code>while</code> loop to count down from 5 to 1.',
    ],
    [
        'id' => 'functions', 'num' => 11, 'ext' => 'py', 'title' => 'Functions',
        'explanation' => '<p>Functions package up reusable logic. Define one with <code>def</code>, give it parameters (optionally with default values), and use <code>return</code> to send a value back to the caller.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            def greet(name, greeting="Hello"):
                return f"{greeting}, {name}!"

            print(greet("Mia"))
            print(greet("Leo", "Hey"))
            CODE,
            'desc' => 'The first call uses the default greeting "Hello"; the second overrides it with "Hey" — showing how default parameters keep functions flexible.',
        ]],
        'exercise' => 'Write a function called <code>multiply</code> that takes two numbers and returns their product. Call it with two different number pairs.',
    ],
    [
        'id' => 'lists', 'num' => 12, 'ext' => 'py', 'title' => 'Lists',
        'explanation' => '<p>A list is an ordered, mutable collection written with square brackets. You can access items by index (starting at 0), slice ranges, and modify the list with methods like <code>append()</code>, <code>remove()</code>, and <code>sort()</code>.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            fruits = ["apple", "banana", "cherry"]
            fruits.append("orange")
            print(fruits[0], fruits[-1])
            print(fruits[1:3])
            CODE,
            'desc' => '<code>append()</code> adds an item to the end. <code>fruits[0]</code> grabs the first item, <code>fruits[-1]</code> the last, and <code>fruits[1:3]</code> slices out a sub-list.',
        ]],
        'exercise' => 'Create a list of 5 favorite movies, print the third one, then add a new movie to the end and print the whole list.',
    ],
    [
        'id' => 'dictionaries', 'num' => 13, 'ext' => 'py', 'title' => 'Dictionaries',
        'explanation' => '<p>A dictionary stores key-value pairs in curly braces, letting you look up a value by its key instead of a numeric position. <code>.items()</code> lets you loop over both keys and values at once.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            student = {"name": "Liam", "age": 14, "grade": "9th"}
            print(student["name"])
            student["age"] = 15
            for key, value in student.items():
                print(key, ":", value)
            CODE,
            'desc' => 'The value is fetched by key, then updated in place, and finally every key/value pair is printed using <code>.items()</code>.',
        ]],
        'exercise' => 'Create a dictionary describing a pet (name, species, age) and print each field on its own line.',
    ],
    [
        'id' => 'tuples', 'num' => 14, 'ext' => 'py', 'title' => 'Tuples',
        'explanation' => '<p>A tuple is like a list but immutable — once created, it cannot be changed. Tuples are written with parentheses and are great for fixed groups of values, like coordinates.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            point = (3, 7)
            x, y = point
            print(x, y)
            print(point[0])
            CODE,
            'desc' => 'The tuple is "unpacked" directly into <code>x</code> and <code>y</code> in one line, and individual items can still be accessed by index.',
        ]],
        'exercise' => 'Create a tuple with three of your favorite colors, then unpack it into three separate variables and print them.',
    ],
    [
        'id' => 'sets', 'num' => 15, 'ext' => 'py', 'title' => 'Sets',
        'explanation' => '<p>A set is an unordered collection of unique values — duplicates are automatically removed. Sets are useful for fast membership checks (<code>in</code>) and for removing duplicates from a list.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            nums = {1, 2, 2, 3, 3, 3}
            print(nums)
            nums.add(4)
            print(3 in nums)
            CODE,
            'desc' => 'Even though duplicates were listed, the set keeps only one of each value. <code>in</code> checks membership and returns a boolean.',
        ]],
        'exercise' => 'Create a list containing duplicate numbers, convert it to a set with <code>set()</code>, and print the result to see the duplicates disappear.',
    ],
    [
        'id' => 'classes-objects', 'num' => 16, 'ext' => 'py', 'title' => 'Classes and Objects',
        'explanation' => '<p>A class is a blueprint for creating objects. <code>__init__</code> runs automatically when an object is created and sets up its attributes; <code>self</code> refers to the specific object the method is being called on.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            class Dog:
                def __init__(self, name, breed):
                    self.name = name
                    self.breed = breed

                def bark(self):
                    return f"{self.name} says Woof!"

            my_dog = Dog("Rex", "Labrador")
            print(my_dog.bark())
            CODE,
            'desc' => 'Creating <code>Dog("Rex", "Labrador")</code> builds an object with those values stored on it; calling <code>.bark()</code> uses <code>self.name</code> to build its message.',
        ]],
        'exercise' => 'Create a <code>Car</code> class with <code>brand</code> and <code>top_speed</code> attributes and a <code>describe()</code> method that returns a sentence about the car.',
    ],
    [
        'id' => 'modules', 'num' => 17, 'ext' => 'py', 'title' => 'Modules',
        'explanation' => '<p>Modules are files full of pre-written code you can reuse with <code>import</code>. Python\'s standard library ships with many useful ones, like <code>math</code> and <code>random</code>.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            import math
            print(math.sqrt(16))

            import random
            print(random.randint(1, 10))
            CODE,
            'desc' => '<code>math.sqrt()</code> computes a square root, and <code>random.randint()</code> returns a random whole number between the two bounds given (inclusive).',
        ]],
        'exercise' => 'Import the <code>datetime</code> module and print the current year using <code>datetime.now().year</code>.',
    ],
    [
        'id' => 'file-handling', 'num' => 18, 'ext' => 'py', 'title' => 'File Handling',
        'explanation' => '<p><code>open()</code> opens a file in a mode like <code>"r"</code> (read), <code>"w"</code> (write/overwrite), or <code>"a"</code> (append). Wrapping it in a <code>with</code> block automatically closes the file for you, even if an error happens.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            with open("notes.txt", "w") as f:
                f.write("Hello, file!")

            with open("notes.txt", "r") as f:
                content = f.read()
                print(content)
            CODE,
            'desc' => 'The first block writes text into <code>notes.txt</code>, replacing anything already there. The second block reopens it for reading and prints the contents.',
        ]],
        'exercise' => 'Write a program that opens a file called <code>names.txt</code> in append mode and adds your name to it on a new line.',
    ],
    [
        'id' => 'error-handling', 'num' => 19, 'ext' => 'py', 'title' => 'Error Handling (try/except)',
        'explanation' => '<p>Wrapping risky code in <code>try</code> lets you catch specific exceptions in an <code>except</code> block instead of crashing the whole program. <code>finally</code> runs no matter what, which is handy for cleanup.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            try:
                num = int(input("Enter a number: "))
                print(10 / num)
            except ValueError:
                print("That's not a valid number")
            except ZeroDivisionError:
                print("Cannot divide by zero")
            finally:
                print("Done")
            CODE,
            'desc' => 'If the user types text, <code>ValueError</code> is caught; if they type <code>0</code>, <code>ZeroDivisionError</code> is caught instead — either way, <code>finally</code> still runs.',
        ]],
        'exercise' => 'Write a small script that divides two numbers entered by the user, wrapped in a <code>try</code>/<code>except</code> that handles dividing by zero gracefully.',
    ],
    [
        'id' => 'comments', 'num' => 20, 'ext' => 'py', 'title' => 'Comments',
        'explanation' => '<p>Use <code>#</code> for a single-line comment. Triple-quoted strings (<code>"""like this"""</code>) are often used as multi-line comments or "docstrings" that document what a function or module does. Good comments explain <em>why</em>, not just <em>what</em>.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            # This calculates the area of a circle
            radius = 5
            area = 3.14 * radius ** 2  # using an approximation of pi
            print(area)
            CODE,
            'desc' => 'The comments clarify intent without affecting how the code runs — Python ignores everything after <code>#</code> on that line.',
        ]],
        'exercise' => 'Go back to one of your earlier exercises and add a short comment above each line explaining what it does.',
    ],
    [
        'id' => 'best-practices', 'num' => 21, 'ext' => 'py', 'title' => 'Best Practices',
        'explanation' => '<p>Use clear, descriptive names instead of single letters; follow the PEP 8 style guide (4-space indents, lowercase_with_underscores for variables); keep functions small and focused; avoid "magic numbers" with no explanation; and comment the tricky parts, not every single line.</p>',
        'examples' => [[
            'code' => <<<'CODE'
            # Hard to understand:
            x = 10
            y = 20
            z = x * y

            # Clearer:
            width = 10
            height = 20
            area = width * height
            CODE,
            'desc' => 'Both snippets compute the same result, but the second version is self-explanatory just from reading the variable names — no extra comment needed.',
        ]],
        'exercise' => 'Pick one of your earlier exercises and rewrite its variable names to be clearer and more descriptive.',
    ],
];
