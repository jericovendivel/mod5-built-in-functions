<!-- 
    Jerico B. Vendivel
    CYB - 201 
    DWEB
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Built-in Functions</title>
    <style>
        :root {
            --primary-color: #6c5ce7; 
            --secondary-color: #a29bfe; 
            --accent-color: #00cec9; 
            --bg-color: #dfe6e9;
            --text-color: #2d3436;
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            background: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        p.subtitle {
            text-align: center;
            color: #636e72;
            margin-bottom: 30px;
            font-style: italic;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        thead {
            background-color: var(--primary-color);
            color: var(--white);
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        /* Zebra Striping */
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: var(--secondary-color);
            color: var(--white);
            transition: 0.3s ease;
        }

        /* Category Headers */
        .category-row {
            background-color: var(--accent-color) !important;
            color: var(--white) !important;
            font-weight: bold;
            text-align: center;
            letter-spacing: 1.5px;
        }

        .code-snippet {
            font-family: 'Courier New', Courier, monospace;
            background: rgba(0,0,0,0.05);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.9em;
        }
        
        tbody tr:hover .code-snippet {
            background: rgba(255,255,255,0.2);
        }

        /* Footer */
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 0.8rem;
            color: #b2bec3;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>PHP String Magic</h1>
        <p class="subtitle">Built-in Function Showcase</p>

        <?php
            // A. Variables for Case Changing
            $string_case = "HOLY ANGEL UNIVERSITY";
            
            // B. Variables for Counting
            $string_name = "Jerico Vendivel"; 

            // C. Variables for Removing/Replacing
            $string_whitespace = "   Hello World   ";
            $string_replace_source = "I love cats and cats are great.";
            $string_repeat = "Ha";

            // D. Variables for Advanced Functions
            $raw_url = "https://www.youtube.com/watch?v=dQw4w9WgXcQ";
            $password = "Secret123";
            $long_text = "The quick brown fox jumps over the lazy dog.";
            $number = 1250000.95;
            $html_string = "<h1>Dangerous String & Code</h1>";
        ?>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Input String</th>
                    <th>PHP Function</th>
                    <th>Output</th>
                </tr>
            </thead>
            <tbody>
                <tr class="category-row"><td colspan="4">Changing the Case of Characters</td></tr>
                <tr>
                    <td>Lowercase</td>
                    <td><?php echo $string_case; ?></td>
                    <td><span class="code-snippet">strtolower()</span></td>
                    <td><?php echo strtolower($string_case); ?></td>
                </tr>
                <tr>
                    <td>Uppercase</td>
                    <td>hello world</td>
                    <td><span class="code-snippet">strtoupper()</span></td>
                    <td><?php echo strtoupper("hello world"); ?></td>
                </tr>
                <tr>
                    <td>Capitalize Words</td>
                    <td>holy angel university</td>
                    <td><span class="code-snippet">ucwords()</span></td>
                    <td><?php echo ucwords("holy angel university"); ?></td>
                </tr>
                <tr>
                    <td>Capitalize First Letter</td>
                    <td>holy angel university</td>
                    <td><span class="code-snippet">ucfirst()</span></td>
                    <td><?php echo ucfirst("holy angel university"); ?></td>
                </tr>

                <tr class="category-row"><td colspan="4">Counting Characters and Words</td></tr>
                <tr>
                    <td>Number of Characters</td>
                    <td><?php echo $string_name; ?></td>
                    <td><span class="code-snippet">strlen()</span></td>
                    <td><?php echo strlen($string_name); ?></td>
                </tr>
                <tr>
                    <td>Number of Words</td>
                    <td><?php echo $string_name; ?></td>
                    <td><span class="code-snippet">str_word_count()</span></td>
                    <td><?php echo str_word_count($string_name); ?></td>
                </tr>

                <tr class="category-row"><td colspan="4">Removing and Replacing Characters</td></tr>
                <tr>
                    <td>Trim Left</td>
                    <td>"   Hello World   "</td>
                    <td><span class="code-snippet">ltrim()</span></td>
                    <td>"<?php echo ltrim($string_whitespace); ?>"</td>
                </tr>
                <tr>
                    <td>Trim Right</td>
                    <td>"   Hello World   "</td>
                    <td><span class="code-snippet">rtrim()</span></td>
                    <td>"<?php echo rtrim($string_whitespace); ?>"</td>
                </tr>
                <tr>
                    <td>Trim Both Sides</td>
                    <td>"   Hello World   "</td>
                    <td><span class="code-snippet">trim()</span></td>
                    <td>"<?php echo trim($string_whitespace); ?>"</td>
                </tr>
                <tr>
                    <td>String Replace (Case Sensitive)</td>
                    <td><?php echo $string_replace_source; ?></td>
                    <td><span class="code-snippet">str_replace('cats', 'dogs')</span></td>
                    <td><?php echo str_replace("cats", "dogs", $string_replace_source); ?></td>
                </tr>
                <tr>
                    <td>String Replace (Case Insensitive)</td>
                    <td><?php echo $string_replace_source; ?></td>
                    <td><span class="code-snippet">str_ireplace('CATS', 'tigers')</span></td>
                    <td><?php echo str_ireplace("CATS", "tigers", $string_replace_source); ?></td>
                </tr>
                <tr>
                    <td>String Repeat</td>
                    <td>Ha</td>
                    <td><span class="code-snippet">str_repeat(5)</span></td>
                    <td><?php echo str_repeat($string_repeat, 5); ?></td>
                </tr>

                <tr class="category-row"><td colspan="4">Advanced & Utility Functions</td></tr>
                <tr>
                    <td>Number Format (Currency)</td>
                    <td>1250000.95</td>
                    <td><span class="code-snippet">number_format(2)</span></td>
                    <td><?php echo number_format($number, 2); ?></td>
                </tr>
                <tr>
                    <td>String Shuffle (Randomize)</td>
                    <td>ABCDEF</td>
                    <td><span class="code-snippet">str_shuffle()</span></td>
                    <td><?php echo str_shuffle("ABCDEF"); ?></td>
                </tr>
                <tr>
                    <td>Substring (Extract)</td>
                    <td><?php echo $string_case; ?></td>
                    <td><span class="code-snippet">substr(0, 4)</span></td>
                    <td><?php echo substr($string_case, 0, 4); ?></td>
                </tr>
                <tr>
                    <td>Comparison (Binary Safe)</td>
                    <td>Hello vs hello</td>
                    <td><span class="code-snippet">strcmp()</span></td>
                    <td><?php echo strcmp("Hello", "hello"); ?></td>
                </tr>
                <tr>
                    <td>HTML Entities (Safety)</td>
                    <td>&lt;h1&gt;Hi&lt;/h1&gt;</td>
                    <td><span class="code-snippet">htmlspecialchars()</span></td>
                    <td><?php echo htmlspecialchars($html_string); ?></td>
                </tr>
                <tr>
                    <td>String Reverse</td>
                    <td>Desserts</td>
                    <td><span class="code-snippet">strrev()</span></td>
                    <td><?php echo strrev("Desserts"); ?></td>
                </tr>
                <tr>
                    <td>Generate Unique ID</td>
                    <td>(System Time)</td>
                    <td><span class="code-snippet">uniqid()</span></td>
                    <td><?php echo uniqid(); ?></td>
                </tr>
                <tr>
                    <td>Encode URL</td>
                    <td><?php echo $raw_url; ?></td>
                    <td><span class="code-snippet">urlencode()</span></td>
                    <td><?php echo substr(urlencode($raw_url), 0, 30) . "..."; ?></td>
                </tr>
                 <tr>
                    <td>Find Position</td>
                    <td><?php echo $long_text; ?></td>
                    <td><span class="code-snippet">strpos('fox')</span></td>
                    <td>Index: <?php echo strpos($long_text, "fox"); ?></td>
                </tr>
            </tbody>
        </table>
        
        <div class="footer">
            &copy; 2026 PHP String Functions Lab | Built by Jerico Vendivel CYB-201
        </div>
    </div>

</body>

</html>
