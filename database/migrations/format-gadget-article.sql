-- Add sections and image alt text to the published article without rewriting its paragraphs.
UPDATE articles
SET konten = REPLACE(
    REPLACE(
        REPLACE(
            REPLACE(
                konten,
                '<p dir="ltr"><span>According to the World Health Organization (WHO),',
                '<h2>How screen time affects play and development</h2><p dir="ltr"><span>According to the World Health Organization (WHO),'
            ),
            '<p dir="ltr"><span>Gadget use before bedtime also requires attention.',
            '<h2>Screen time and bedtime</h2><p dir="ltr"><span>Gadget use before bedtime also requires attention.'
        ),
        '<p dir="ltr"><span>So, how can parents reduce gadget use in children',
        '<h2>How to set screen time limits</h2><p dir="ltr"><span>So, how can parents reduce gadget use in children'
    ),
    'yichi-hardware-tool-toy-mainan-perkakas-anak-simulasi-pertukangan-td46.jpg" alt=""',
    'yichi-hardware-tool-toy-mainan-perkakas-anak-simulasi-pertukangan-td46.jpg" alt="Children''s pretend-play tool set"'
)
WHERE slug = 'impact-of-gadget-use-on-early-childhood'
  AND LOWER(status) = 'published'
  AND INSTR(konten, '<h2>How screen time affects play and development</h2>') = 0
  AND INSTR(konten, '<p dir="ltr"><span>According to the World Health Organization (WHO),') > 0;
