<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__ . '/settings.php';
Route::get('/ping', fn() => 'hello from docker');

Route::get('problem-solving', function () {
    // $items = twoSum([2, 5, 1, 69, 11], 6);
    // $items = twoSum([1, 3, 2, 4], 6);
    // $items = twoSum([15, 11, 7, 2], 9);
    // $items = twoSum([3, 2, 4], 6);
    // $items = twoSum([5, -1], 4);
    // dd($items);

    // $seenOnce = firstUniqueChar('aaabggyg');
    // $seenOnce = firstUniqueChar("leetcode");
    // $seenOnce = firstUniqueChar("loveleetcode");
    // $seenOnce = firstUniqueChar("aabb");
    // dd($seenOnce);

    // $isValid = isValid("{[]}"); // true
    // $isValid = isValid("}{"); // false
    // $isValid = isValid("(]}"); // false
    // $isValid = isValid("([)]");
    // $isValid = isValid("()");        // true
    // $isValid = isValid("()[]{}");    // true
    // $isValid = isValid("{[]}");      // true
    // $isValid = isValid("(]");        // false
    // $isValid = isValid("([)]");      // false
    // $isValid = isValid("((");        // false
    // $isValid = isValid(")(");
    // $isValid = isValid("(])"); // false
    // $isValid = isValid(")()"); // false
    // $isValid = isValid("((((((((");
    // $maxProfit = maxProfit([7, 1, 5, 3, 6, 4]); // 5
    // $maxProfit = maxProfit([7, 6, 4, 3, 1]); // 0
    // $maxProfit = maxProfit([2, 4, 1]); // 2 
    // $maxProfit = maxProfit([1, 2]); // 1
    // $maxProfit = maxProfit([3, 10, 1, 5]); // 7
    // $maxProfit = maxProfit([]); // 0

    // $text = isPalindrome('A man, a plan, a canal: Panama');
    // $length = lengthOfLongestSubstring('abcadefdg');
    // $words = groupAnagrams(["eat", "tea", "tan", "ate", "nat", "bat"]);

    // dd($words);
});

// function groupAnagrams(array $words): array
// {
//     $seen = [];
//     foreach ($words as $word) {
//         $count = array_fill(0, 26, 0);
//         for ($i = 0; $i < strlen($word); $i++) {
//             $count[ord($word[$i]) - ord('a')]++;
//         }

//         $key = implode(',', $count);
//         $seen[$key][] = $word;

//         // $word_arr = str_split($word);
//         // sort($word_arr);
//         // $word_arr = implode('', $word_arr);
//         // $seen[$word_arr][] = $word;
//     }

//     return array_values($seen);
// }

// function lengthOfLongestSubstring(string $s): int
// {
//     $max = 0;
//     $strLen = strlen($s);
//     if ($s === "") {
//         return $max;
//     }
//     $left = 0;
//     $lastSeen = [];
//     for ($right = 0; $right < $strLen; $right++) {
//         if (isset($lastSeen[$s[$right]])) {
//             if ($lastSeen[$s[$right]] >= $left) {
//                 $left = $lastSeen[$s[$right]] + 1;
//             }
//         }
//         $lastSeen[$s[$right]] = $right;
//         $length = ($right - $left) + 1;
//         if ($length > $max) {
//             $max = $length;
//         }
//     }

//     return $max;
// }

// function maxProfit(array $prices): int
// {
//     $count = count($prices);
//     $profit = 0;
//     if (empty($prices)) {
//         return $profit;
//     }
//     $min = $prices[0];

//     for ($i = 0; $i < $count; $i++) {
//         if ($prices[$i] < $min) {
//             $min = $prices[$i];
//         }
//         $sum = $prices[$i] - $min;
//         if ($sum > $profit) {
//             $profit = $sum;
//         }
//         // dump($min, $prices[$i], $sum, $profit);
//     }
//     return $profit;
// }

// function twoSum(array $nums, int $target): array
// {

//     $seen = [];

//     $count = count($nums);

//     for ($i = 0; $i < $count; $i++) {
//         $needed = $target - $nums[$i];
//         if (isset($seen[$needed])) {
//             return [$seen[$needed], $i];
//         }
//         $seen[$nums[$i]] = $i;
//     }

//     return $seen;
// }

// function isPalindrome(string $s): bool
// {
//     $i = 0;
//     $j = strlen($s) - 1;
//     while ($i < $j) {
//         while ($i < $j && !ctype_alnum($s[$i])) {
//             $i++;
//         }
//         while ($i < $j && !ctype_alnum($s[$j])) {
//             $j--;
//         }
//         if (strtolower($s[$i]) !== strtolower($s[$i])) {
//             return false;
//         }
//         $i++;
//         $j--;
//     }

//     // $s = strtolower($s);
//     // $s = preg_replace('/[^a-z0-9]/', '', $s);
//     // $s = str_split($s);
//     // $count = count($s);
//     // for ($i = 0, $j = $count - 1; $i < $j; $i++, $j--) {
//     //     if ($s[$i] !== $s[$j]) {
//     //         return false;
//     //     }
//     // }
//     return true;
// }
// function maxProfit(array $prices): int
// {
//     $profit = 0;
//     $max = 0;
//     $count = count($prices);
//     $min_price = empty($prices) ? 0 : $prices[0];

//     for ($i = 0; $i < $count; $i++) {
//         if ($prices[$i] < $min_price) {
//             $min_price = $prices[$i];
//         }
//         $max = $prices[$i] - $min_price;
//         if ($max > $profit) {
//             $profit = $max;
//         }
//     }

//     return $profit;
// }

// function isValid(string $s): bool
// {
//     $stack = [];
//     $map = [
//         '(' => ')',
//         '[' => ']',
//         '{' => '}'

//     ];

//     $s = str_split($s);
//     foreach ($s as $item) {
//         if (isset($map[$item])) {
//             array_push($stack, $item);
//         } else {
//             if (empty($stack)) {
//                 return false;
//             }
//             $top = array_pop($stack);
//             if ($map[$top] !== $item) {
//                 return false;
//             }
//         }
//     }
//     return empty($stack);
// }

// function firstUniqueChar(string $text): int
// {
//     $seen = [];
//     $arr = str_split($text);
//     foreach ($arr as $i => $letter) {
//         if (isset($seen[$letter])) {
//             $seen[$letter] = $seen[$letter] + 1;
//         } else {
//             $seen[$letter] = 1;
//         }
//     }

//     $seenOnce = array_filter($seen, function ($item) {
//         return $item === 1;
//     });

//     $letterOne = array_key_first($seenOnce);

//     if ($letterOne !== null) {
//         return array_search($letterOne, $arr);
//     }

//     return -1;
// }

// function twoSum(array $nums, int $target): array
// {
//     $seen = [];
//     foreach ($nums as $i => $num) {
//         $needed = $target - $num;
//         if (isset($seen[$needed])) {
//             return [$seen[$needed], $i];
//         }

//         $seen[$num] = $i;
//     }

//     return [];
// }