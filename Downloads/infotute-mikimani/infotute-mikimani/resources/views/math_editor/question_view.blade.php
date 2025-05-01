<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>Show Math</title>

        <meta name='csrf-param' content='authenticity_token'>
        <meta name="csrf-token" content="{{ csrf_token() }}">


        <script>
            window.MathJax = {
              tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                packages: {'[+]': ['mhchem']}
              },
              loader: { load: ['[tex]/mhchem'] },
              startup: { typeset: true }
            };
          </script>
          <script src="js/tex-chtml.js"></script>
          {{-- <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-chtml.js"></script> --}}
      <style>
          mjx-container[jax="CHTML"][display="true"]{
              text-align: left !important;
          }
      </style>

    </head>
    <body>
        @foreach ($questions as $question)

        <p style="text-align: left;">\[{{ $question->question }}\]</p>

        @endforeach


    </body>
</html>
