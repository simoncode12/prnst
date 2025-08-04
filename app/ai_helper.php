<?php
// FILE: app/ai_helper.php

/**
 * Placeholder function to generate text with AI.
 * This is an ADVANCED SIMULATION that uses templates and video data.
 * For truly unique content, REPLACE THIS with your real AI API call logic.
 *
 * @param string $prompt The prompt containing video data.
 * @param string $type The content type ('title' or 'description').
 * @return string The AI-generated text.
 */
function generateAIText(string $prompt, string $type): string
{
    // --- Extract data from the prompt ---
    preg_match("/Original Title: (.*?)\n/", $prompt, $matches_title);
    $original_title = trim($matches_title[1] ?? 'scene');

    preg_match("/Models: (.*?)\n/", $prompt, $matches_models);
    $models_str = trim($matches_models[1] ?? '');
    $models = array_filter(array_map('trim', explode(',', $models_str)));

    preg_match("/Categories: (.*?)\n/", $prompt, $matches_categories);
    $categories_str = trim($matches_categories[1] ?? '');
    $categories = array_filter(array_map('trim', explode(',', $categories_str)));
    
    // Helper function to pick a random item from an array
    $pick = fn(array $arr) => $arr[array_rand($arr)];

    // --- Title Generation Logic ---
    if ($type === 'title') {
        $model1 = $models[0] ?? 'Hot Babe';
        $model2 = $models[1] ?? '';
        $primary_cat = $categories[0] ?? 'Hot';

        $templates = [
            "Watch {model1} in a Steamy {cat} Scene",
            "{model1} Gets Her {cat} Fantasies Fulfilled",
            "Uncensored {cat} Action with the Stunning {model1}",
            "You Won't Believe What {model1} Does in This Video",
        ];
        
        if (count($models) > 1) {
            $templates[] = "{model1} and {model2} Share a Naughty {cat} Moment";
            $templates[] = "A Wild {cat} Experience with {model1} and {model2}";
        }

        $chosen_template = $pick($templates);
        $new_title = str_replace(['{model1}', '{model2}', '{cat}'], [$model1, $model2, $primary_cat], $chosen_template);
        
        return ucwords($new_title);
    }

    // --- Description Generation Logic ---
    if ($type === 'description') {
        $model1 = $models[0] ?? 'a stunning model';
        $primary_cat = $categories[0] ?? 'amazing';
        $site_name = 'PornShorts.xyz';
        $title = ucwords($original_title);

        // Pools of sentences to create variety
        $openings = [
            "Get ready to see the incredible {model1} like never before in this hot {cat} video titled '{title}'.",
            "In this must-watch scene, {model1} explores her wild side in an unforgettable {cat} performance.",
            "If you're a fan of {model1}, then this {cat} video is a dream come true. Watch as she takes things to the next level.",
        ];

        $bodies = [
            "She proves why she's a fan favorite with a passionate and intense performance that will leave you breathless.",
            "The chemistry is off the charts, delivering non-stop action and pure erotic energy from start to finish.",
            "This scene captures a raw and authentic encounter, showcasing incredible passion and stunning visuals.",
        ];

        if (count($models) > 1) {
            $model2 = $models[1] ?? 'her lucky partner';
            $bodies[] = "She's joined by {model2} for a steamy session that pushes all the boundaries.";
            $bodies[] = "Things get heated quickly when {model2} enters the picture, leading to an explosive climax.";
        }
        
        $keywords = array_slice($categories, 0, 5); // Get up to 5 categories for tags
        $keyword_str = implode(', ', $keywords);

        $closings = [
            "This video features top tags like {keywords}, making it a perfect watch for fans of the genre.",
            "With high-definition quality, every sensual detail of this encounter is captured beautifully.",
            "Don't miss out on this exclusive scene. Watch '{title}' in full HD now on {site_name}!",
        ];

        // Assemble the description
        $new_desc = $pick($openings) . " " . $pick($bodies) . "\n\n" . $pick($closings);

        // Replace placeholders
        $new_desc = str_replace(
            ['{model1}', '{model2}', '{cat}', '{title}', '{keywords}', '{site_name}'],
            [$model1, ($models[1] ?? ''), $primary_cat, $title, $keyword_str, $site_name],
            $new_desc
        );

        return $new_desc;
    }

    return "Failed to generate text.";
}