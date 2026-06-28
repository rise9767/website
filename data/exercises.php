<?php
/**
 * exercises.php (data)
 * ----------------------------------------------------------------------
 * Standalone coding challenges for the Exercises page. Each item has a
 * prompt, expected output, and a solution shown/hidden via JS.
 * ----------------------------------------------------------------------
 */

return [
    'python' => [
        [
            'id' => 'py-ex-1',
            'title' => 'Even or Odd',
            'difficulty' => 'Beginner',
            'prompt' => 'Write a program that asks the user for a whole number and prints whether it is even or odd.',
            'expected' => "Enter a number: 7\nThat number is odd.",
            'solution' => <<<'CODE'
            num = int(input("Enter a number: "))
            if num % 2 == 0:
                print("That number is even.")
            else:
                print("That number is odd.")
            CODE,
        ],
        [
            'id' => 'py-ex-2',
            'title' => 'Sum of a List',
            'difficulty' => 'Beginner',
            'prompt' => 'Given the list [4, 8, 15, 16, 23, 42], write a program that prints the total of all the numbers.',
            'expected' => "Total: 108",
            'solution' => <<<'CODE'
            numbers = [4, 8, 15, 16, 23, 42]
            total = sum(numbers)
            print("Total:", total)
            CODE,
        ],
        [
            'id' => 'py-ex-3',
            'title' => 'FizzBuzz (1 to 15)',
            'difficulty' => 'Intermediate',
            'prompt' => 'Print the numbers 1 to 15. For multiples of 3, print "Fizz". For multiples of 5, print "Buzz". For multiples of both, print "FizzBuzz".',
            'expected' => "1\n2\nFizz\n4\nBuzz\nFizz\n7\n8\nFizz\nBuzz\n11\nFizz\n13\n14\nFizzBuzz",
            'solution' => <<<'CODE'
            for i in range(1, 16):
                if i % 15 == 0:
                    print("FizzBuzz")
                elif i % 3 == 0:
                    print("Fizz")
                elif i % 5 == 0:
                    print("Buzz")
                else:
                    print(i)
            CODE,
        ],
        [
            'id' => 'py-ex-4',
            'title' => 'Word Counter',
            'difficulty' => 'Intermediate',
            'prompt' => 'Write a function that takes a sentence and returns how many words it contains.',
            'expected' => "Word count: 6",
            'solution' => <<<'CODE'
            def count_words(sentence):
                return len(sentence.split())

            sentence = "Python makes counting words very easy"
            print("Word count:", count_words(sentence))
            CODE,
        ],
    ],
    'php' => [
        [
            'id' => 'php-ex-1',
            'title' => 'Temperature Converter',
            'difficulty' => 'Beginner',
            'prompt' => 'Write a script that converts a Celsius temperature (variable $celsius = 25) to Fahrenheit and echoes the result.',
            'expected' => "25°C is 77°F",
            'solution' => <<<'CODE'
            <?php
            $celsius = 25;
            $fahrenheit = ($celsius * 9 / 5) + 32;
            echo "{$celsius}°C is {$fahrenheit}°F";
            ?>
            CODE,
        ],
        [
            'id' => 'php-ex-2',
            'title' => 'Largest Number in an Array',
            'difficulty' => 'Beginner',
            'prompt' => 'Given $numbers = [12, 45, 3, 67, 21], write a script that finds and echoes the largest value.',
            'expected' => "Largest: 67",
            'solution' => <<<'CODE'
            <?php
            $numbers = [12, 45, 3, 67, 21];
            $largest = max($numbers);
            echo "Largest: " . $largest;
            ?>
            CODE,
        ],
        [
            'id' => 'php-ex-3',
            'title' => 'Palindrome Checker',
            'difficulty' => 'Intermediate',
            'prompt' => 'Write a function that checks whether a given word reads the same forwards and backwards (a palindrome), and test it with "level".',
            'expected' => "\"level\" is a palindrome",
            'solution' => <<<'CODE'
            <?php
            function isPalindrome($word) {
                return $word === strrev($word);
            }

            $word = "level";
            if (isPalindrome($word)) {
                echo "\"$word\" is a palindrome";
            } else {
                echo "\"$word\" is not a palindrome";
            }
            ?>
            CODE,
        ],
        [
            'id' => 'php-ex-4',
            'title' => 'Simple Grade Lookup',
            'difficulty' => 'Intermediate',
            'prompt' => 'Using an associative array of student => score, loop through it and echo each student\'s name with a Pass/Fail label (passing is 60 or above).',
            'expected' => "Mia: Pass\nJo: Fail\nSam: Pass",
            'solution' => <<<'CODE'
            <?php
            $scores = ["Mia" => 88, "Jo" => 42, "Sam" => 60];
            foreach ($scores as $name => $score) {
                $result = $score >= 60 ? "Pass" : "Fail";
                echo "$name: $result\n";
            }
            ?>
            CODE,
        ],
    ],
];
