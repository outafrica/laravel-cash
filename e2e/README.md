# Cases all three languages share

The PHP, Go and Rust tests each read these files, so the three give the same answers. The answers are described in [docs/answers.md](../docs/answers.md).

- `codes.json`: the fields of options, answers and stale entries, in order, and every code. Each language must know exactly these.
- `countries.json`: what `countries` gives. Each case gives `currency`, or none, then `countries` in order, or `error: true` for a currency that isn't one. 
- `options.json`: what `options` lists. Each case gives `country`, `currency` and, if any, `from`, then either `services`, the codes of the options in order, or `error: true` for input that is a programming mistake:

  ```json
  {"country": "KE", "currency": "KES", "services": ["ke.western_union"]}
  ```

  Instead of `services`, a case may give `options`, the whole list as JSON.
- `checks.json`: what `check` answers. Each case gives `service`, `field`, `value` and, if any, `from`, then the answer's fields that matter for it, or `error: true` for a programming mistake. A field left out isn't compared, except that `from`, `reason` and `warnings` are always compared, as `null` and `[]` when left out. The answer's `from` is the case's `from`, or its `answer_from` where the case gives the country another way, such as `usa`.
- `stale.json`: what `stale` gives on a day, `today`, or `error: true` for a date that isn't one.
- `bad-data/`: a data file with mistakes put in, and the problems each language's data check must find in it, in order, word for word.

A case may have a `why`, which no test reads, saying what it shows. The cases come with the data that makes them true: a change to a data file changes its cases in the same pull request.
