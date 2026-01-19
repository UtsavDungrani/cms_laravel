<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class InjectLoadingScreen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (mixed)  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only modify typical HTML responses
        $contentType = $response->headers->get('Content-Type');
        if (!$contentType || stripos($contentType, 'text/html') === false) {
            return $response;
        }

        $content = $response->getContent();

        // Avoid duplicate injection and ensure there's a </body>
        if (!$content || stripos($content, 'id="app-global-loader"') !== false) {
            return $response;
        }
        $bodyClosePos = stripos($content, '</body>');
        if ($bodyClosePos === false) {
            return $response;
        }

        $injection = \trim($this->loaderMarkup());
        $modified = substr($content, 0, $bodyClosePos)
            . "\n" . $injection . "\n"
            . substr($content, $bodyClosePos);

        $response->setContent($modified);
        return $response;
    }

    private function loaderMarkup(): string
    {
        // Self-contained CSS + JS to avoid relying on project assets
        return <<<HTML
<!-- Global Loader Injection -->
<style>
  .app-global-loader{position:fixed;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.9);backdrop-filter:saturate(180%) blur(4px);z-index:2147483000;transition:opacity .2s ease;}
  .app-global-loader.hidden{opacity:0;pointer-events:none;}
  .app-global-loader .spinner{width:56px;height:56px;border-radius:50%;border:4px solid #cfd8dc;border-top-color:#3490dc;animation:spin 1s linear infinite;}
  @keyframes spin{to{transform:rotate(360deg)}}
</style>
<div id="app-global-loader" class="app-global-loader" aria-hidden="true" role="status">
  <div class="spinner" aria-label="Loading"></div>
</div>
<script>
  (function(){
    var loader = document.getElementById('app-global-loader');
    if(!loader){return;}
    var visibleCount = 0;
    var showTimeout = null;

    function show(immediate){ 
      visibleCount++; 
      if(immediate){
        hardShow();
      } else if(!showTimeout && loader.classList.contains('hidden')){
        showTimeout = setTimeout(function(){
          loader.classList.remove('hidden');
        }, 300);
      }
    }

    function hide(){ 
      visibleCount = Math.max(visibleCount-1, 0); 
      if(visibleCount===0){ 
        if(showTimeout){ clearTimeout(showTimeout); showTimeout = null; }
        loader.classList.add('hidden'); 
      } 
    }

    function hardShow(){ 
      if(showTimeout){ clearTimeout(showTimeout); showTimeout = null; }
      loader.classList.remove('hidden'); 
      visibleCount = Math.max(visibleCount, 1); 
    }

    // Initially show until full load
    hardShow();
    window.addEventListener('load', function(){ setTimeout(function(){ visibleCount = 0; loader.classList.add('hidden'); }, 50); });
    window.addEventListener('beforeunload', function(){ hardShow(); });

    // Link navigation
    document.addEventListener('click', function(e){
      var a = e.target && e.target.closest ? e.target.closest('a') : null;
      if(!a) return;
      var href = a.getAttribute('href');
      if(!href || href === '#' || /^javascript:/i.test(href)) return;
      var target = a.getAttribute('target');
      if(target === '_blank') return;
      if(a.hasAttribute('data-no-loader')) return;
      hardShow();
    }, true);

    // Form submissions
    document.addEventListener('submit', function(e){
      var form = e.target;
      if(form && !form.hasAttribute('data-no-loader')){ hardShow(); }
    }, true);

    // fetch API hook
    if(window.fetch){
      var _fetch = window.fetch;
      window.fetch = function(){
        show(false);
        return _fetch.apply(this, arguments)
          .then(function(res){ hide(); return res; })
          .catch(function(err){ hide(); throw err; });
      };
    }

    // XHR hook
    if(window.XMLHttpRequest){
      var XHR = window.XMLHttpRequest;
      var _open = XHR.prototype.open;
      var _send = XHR.prototype.send;
      XHR.prototype.open = function(){ this._app_loader_tracked = true; return _open.apply(this, arguments); };
      XHR.prototype.send = function(){ if(this._app_loader_tracked){ show(false); this.addEventListener('loadend', hide); } return _send.apply(this, arguments); };
    }
  })();
</script>
<!-- /Global Loader Injection -->
HTML;
    }
}
