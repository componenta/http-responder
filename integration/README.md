# Response integration fixture

The fixture installs the local HTTP Responder with `componenta/di ^6.1`, `componenta/config ^4.1`, `componenta/mimetype-detector ^3.1`, `componenta/validation ^4.1` and `componenta/http-emitter ^2.0.1`. The workflow copies the package to `../.ci-under-test` before Composer resolves these dependencies.

The tests build services using DI attribute discovery and configuration providers, then check response construction and native CLI emission. The separate CGI fixture checks HTTP fields with Nyholm and Guzzle.
