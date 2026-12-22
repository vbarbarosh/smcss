# smcss

Utility classes for prototyping layouts, written in Sass. What it is and how
it is used: [README.md](README.md). Read [CODING.md](CODING.md) before the
first change: the conventions of this repository.

## Class names

`abs-XX-YY` puts the point `XX` of the element on the point `YY` of its
parent; `fix-XX-YY` does the same in the window. The same point of both is
written once: `abs-cb`, never `abs-cb-cb`, and a class with such a name is
removed, not corrected. The points and the whole rule are in
[CODING.md](CODING.md), "Class names".
