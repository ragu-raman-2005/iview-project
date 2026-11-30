<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <script>
                    document.write(new Date().getFullYear())
                </script> © i-VIEW &nbsp;<img src="{{ asset('images/fix.svg') }}" alt=""
                    height="20" width="20">

            </div>
            <div class="col-sm-6">
                <div class="text-sm-right d-none d-sm-block">
                    Design & Develop by HEPL

                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <section class=container>
            <div class="row">
                <div class="col-xs-12 text-center">
                </div>
            </div>
        </section>



        <section id="fixed-form-container" style="display: none;">
            <form action="javascript:void(0)" id="supportsubmit" method="post" enctype="multipart/form-data">
                @csrf
                <div class="button" id="support_expand_btn"><i class="fa fa-envelope" aria-hidden="true"></i>
                    Support</div>
                <div class="body">
                    <div class="form-group">
                        <label for="email">Suggestion:</label>
                        <input type="email" class="form-control" id="email" name="email" value="helpdesk@hsoft.com" hidden>

                    </div>
                    <div class="form-group">
                        <textarea name="supporttextarea" id="supporttextarea" cols="30" rows="10" class="form-control" required></textarea>
                    </div>

                    <button type="submit" id="suggestion" class="btn btn-success">Send</button>
                </div>

            </form>

        </section>
    </div>

</footer>
