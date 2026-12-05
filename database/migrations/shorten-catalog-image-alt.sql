-- Update the four long descriptions shown in the homepage audit.
UPDATE products
SET alt_gambar = CASE alt_gambar
    WHEN 'Smooth natural wooden Montessori object permanence box with tray and red wooden ball'
        THEN 'Wooden permanence box with red ball'
    WHEN 'Colorful soft PVC stacking rings tower and embossed number blocks set for babies 6 months and up'
        THEN 'Soft stacking rings and number blocks'
    WHEN 'Set of pastel soft squeeze animal building blocks with embossed numbers and shapes for babies'
        THEN 'Pastel animal blocks with raised numbers'
    WHEN 'Natural wooden Montessori busy board with 8 different toggle switches and colorful LED lights'
        THEN 'Wooden busy board with switches and LEDs'
    ELSE alt_gambar
END
WHERE alt_gambar IN (
    'Smooth natural wooden Montessori object permanence box with tray and red wooden ball',
    'Colorful soft PVC stacking rings tower and embossed number blocks set for babies 6 months and up',
    'Set of pastel soft squeeze animal building blocks with embossed numbers and shapes for babies',
    'Natural wooden Montessori busy board with 8 different toggle switches and colorful LED lights'
);
