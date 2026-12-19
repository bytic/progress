# progress

## Styling

The compiled CSS supports two inherited custom properties for stepper theming:

```css
.checkout {
  --progress-stepper-accent: #7c3aed;
  --progress-stepper-figure-size: 2.75rem;
}
```

Apply the class to a stepper or its ancestor. Completed-step colors and the active
shadow are derived from the accent where `color-mix()` is supported; otherwise
the compiled defaults are used. The marker size also adjusts connector positions.

For build-time customization, set Sass variables before importing the package:

```scss
$progress_stepper_color_active: #7c3aed;
$progress_stepper_figure_size: 2.75rem;
$progress-spinners-color: #7c3aed;

@import "path/to/progress/resources/assets/scss/progress";
```

Additional stepper, spinner, and text-loader defaults are in
`resources/assets/scss/_variables.scss`, `spinners/_variables.scss`, and
`loaders/_variables.scss`. Existing `!default` variables remain available for
more specific overrides.




#### Inspiration
* https://github.com/GeneaLabs/laravel-multi-step-progressbar
* https://github.com/mtownsend5512/progress
* https://github.com/Ealore/Progress
* https://github.com/mdxpl/Progress

Html & CSS
* https://material.io/archive/guidelines/components/steppers.html#steppers-types-of-steppers
* http://tcavalin.github.io/stepProgress/
* https://kodhus.com/framework/components/view/step-progress-bar
* http://kodhus.com/newsite/step-progress-bar-css-only/
* https://codepen.io/lookininward/pen/LYpxPPo
* https://github.com/bekamais/angular-custom-stepper
* https://opencollective.com/phpfoundation/contribute/sponsors-34207/checkout

Css Spinners
* https://matejkustec.github.io/SpinThatShit/
* https://codepen.io/jenning/pen/YzNmzaV