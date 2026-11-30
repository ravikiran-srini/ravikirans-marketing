add_action('wp_footer', function () {
    if (is_admin() || is_feed() || is_404()) { return; }
    $form = do_shortcode('[fluentform id="3"]');
    ?>
    <style>
    #nl-pop{display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.55);align-items:flex-start;justify-content:center;padding:12vh 16px 140px;overflow:auto}
    #nl-pop.nl-open{display:flex}
    #nl-pop .nl-box{background:#fff;max-width:380px;width:100%;border-radius:8px;padding:20px 18px 16px;position:relative;box-shadow:0 10px 40px rgba(0,0,0,.3)}
    #nl-pop .nl-x{position:absolute;top:2px;right:8px;background:none;border:0;font-size:26px;line-height:1;cursor:pointer;color:#555;padding:4px 8px}
    #nl-pop h3{margin:0 24px 4px 0;font-size:18px;line-height:1.3}
    #nl-pop p.nl-sub{margin:0 0 10px;color:#555;font-size:13px;line-height:1.4}
    #nl-pop .ff-el-group{margin-bottom:8px !important}
    #nl-pop label,#nl-pop .ff-el-input--label label{font-size:13px !important;margin-bottom:3px !important;line-height:1.3 !important}
    #nl-pop input[type=text],#nl-pop input[type=email]{font-size:16px !important;height:40px !important;min-height:0 !important;padding:6px 10px !important}
    #nl-pop .ffc-captcha img{height:26px !important;width:auto !important}
    #nl-pop button.ff-btn-submit{font-size:13px !important;padding:8px 16px !important;min-height:0 !important;line-height:1.2 !important;margin:0 !important}
    #nl-pop .ff-t-container,#nl-pop .ff-el-group:last-child{margin-bottom:0 !important}
    @media (min-width:601px){
    #nl-pop{align-items:center;padding:24px}
    #nl-pop .nl-box{max-width:480px;padding:32px 32px 28px}
    #nl-pop h3{font-size:24px;margin:0 28px 8px 0}
    #nl-pop p.nl-sub{font-size:15px;margin:0 0 20px}
    #nl-pop .ff-el-group{margin-bottom:18px !important}
    #nl-pop label,#nl-pop .ff-el-input--label label{font-size:14px !important;margin-bottom:6px !important}
    #nl-pop input[type=text],#nl-pop input[type=email]{font-size:16px !important;height:44px !important;padding:8px 14px !important}
    #nl-pop .ffc-captcha img{height:30px !important;margin-bottom:6px !important}
    #nl-pop button.ff-btn-submit{font-size:14px !important;padding:12px 26px !important;margin-top:6px !important}
    }
    </style>
    <div id="nl-pop" role="dialog" aria-modal="true" aria-label="Newsletter signup">
        <div class="nl-box">
            <button type="button" class="nl-x" aria-label="Close">&times;</button>
            <h3>Get free exam-prep tips by email</h3>
            <p class="nl-sub">Weekly Azure, AWS and Microsoft certification updates. Unsubscribe anytime.</p>
            <?php echo $form; ?>
        </div>
    </div>
    <script>
    (function(){
        var KEY='nl_popup_done', pop=document.getElementById('nl-pop');
        if(!pop) return;
        var seen=false; try{ seen=!!localStorage.getItem(KEY); }catch(e){}
        var force=/[?&]nlpopup=1/.test(location.search);
        if(seen && !force) return;
        function done(){ try{ localStorage.setItem(KEY,'1'); }catch(e){} }
        function close(){ pop.classList.remove('nl-open'); done(); }
        pop.querySelector('.nl-x').addEventListener('click', close);
        pop.addEventListener('click', function(e){ if(e.target===pop) close(); });
        document.addEventListener('keydown', function(e){ if(e.key==='Escape') close(); });
        new MutationObserver(function(){
            if(pop.querySelector('.ff-message-success')){ done(); setTimeout(close,3500); }
        }).observe(pop,{childList:true,subtree:true});
        setTimeout(function(){
            var h=pop.querySelector('input[name="signup_page"]'); if(h) h.value=location.href;
            pop.classList.add('nl-open');
        }, 4000);
    })();
    </script>
    <?php
}, 5);
