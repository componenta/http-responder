# Standalone CGI interoperability

Installs the working responder with the `componenta/http-emitter ^2.0.1` and `componenta/mimetype-detector ^3.1` constraints.

Runs real native CGI with PHP 8.4 and 8.5. Checks HTTP status, exact bytes, framing, HEAD, a prepared range response, 304 metadata, 416 and offloaded responses. The fixture exercises the detector through the responder. The [DI integration](../README.md) separately covers Validation 4.1 and DI 6.1.

The matrix covers Nyholm and Guzzle PSR-17 implementations for each PHP version. A denied response also verifies that previously staged file-offload instructions cannot select a file.

The private-cache scenario verifies that old response and native nginx expiration overrides cannot survive the explicit no-store policy. It checks the CGI output, not the behavior of a running nginx cache.
