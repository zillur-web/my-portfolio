@extends('frontend.layouts.app')
@section('content')
@php
    $editing = $editing ?? false;
    $raw = fn (string $key, string $fallback = '') => $site[$key] ?? $fallback;
    $s = function (string $key, string $fallback = '') use ($site, $editing) {
        $value = e($site[$key] ?? $fallback);
        if (! $editing) {
            return $value;
        }
        $long = in_array($key, ['hero_description', 'about_paragraph_one', 'about_paragraph_two', 'skills_intro', 'services_intro', 'experience_intro', 'projects_intro', 'contact_intro'], true);

        return '<span class="live-field" contenteditable="true" spellcheck="false" data-key="'.e($key).'"'.($long ? ' data-multiline="1"' : '').'>'.$value.'</span>';
    };
    $lines = fn (string $key) => \App\Support\TextList::from($site[$key] ?? '');
@endphp

<section id="hero">
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>
  <div class="container">
    <div class="hero-grid">
      <div class="hero-content">
        <div class="hero-eyebrow">
          <span class="dot"></span>
          {!! $s('eyebrow', 'Open for new work') !!}
        </div>
        <h1 class="hero-name">{!! $s('first_name', 'Zillur') !!} <br><span class="gradient-text">{!! $s('last_name', 'Rahman') !!}</span></h1>
        <div class="hero-role">{!! $s('role', 'Software engineer, PHP & Laravel') !!}</div>
        <p class="hero-desc">{!! $s('hero_description') !!}</p>
        <div class="hero-tags">
          @foreach ($lines('hero_tags') as $tag)
            <span class="tag">@if ($editing)<span class="live-field" contenteditable="true" spellcheck="false" data-list="hero_tags">{{ $tag }}</span>@else{{ $tag }}@endif</span>
          @endforeach
          @if ($editing)
            <button type="button" class="tag live-add" data-add="hero_tags">+</button>
          @endif
        </div>
        <div class="hero-btns">
          @if (! empty($site['cv_path']))
            <a href="{{ route('cv.download') }}" class="btn-primary">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="M7 11l5 5 5-5"/><path d="M5 20h14"/></svg>
              Download CV
            </a>
          @endif
          <a href="#contact" class="btn-secondary">{!! $s('secondary_button', 'Write to me') !!}</a>
        </div>
      </div>

      <div class="hero-visual">
        <div class="avatar-card">
          <div class="avatar-initials">
            <img src="{{ asset('assets/frontend/images/me.png') }}" alt="{{ $raw('first_name') }} {{ $raw('last_name') }}" class="avatar-img">
          </div>
          <div class="avatar-name">{!! $s('first_name', 'Zillur') !!} {!! $s('last_name', 'Rahman') !!}</div>
          <div class="avatar-title">{!! $s('role') !!}</div>
          <div class="avatar-stats">
            <div class="stat-item">
              <div class="stat-num">{!! $s('years_stat', '4+') !!}</div>
              <div class="stat-label">{!! $s('years_label', 'Years writing PHP') !!}</div>
            </div>
            <div class="stat-item">
              <div class="stat-num">{!! $s('projects_stat', '70+') !!}</div>
              <div class="stat-label">{!! $s('projects_label', 'Projects shipped') !!}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-img-wrap reveal">
        <div class="about-code-card">
          <div class="code-topbar">
            <span class="code-dot cd-red"></span>
            <span class="code-dot cd-yellow"></span>
            <span class="code-dot cd-green"></span>
            <span class="code-file">today.php</span>
          </div>
          <div class="code-body">
            <div><span class="c-purple">&lt;?php</span></div>
            <div>&nbsp;</div>
            <div><span class="c-blue">class</span> <span class="c-yellow">{{ \Illuminate\Support\Str::studly($raw('first_name', 'Zillur').$raw('last_name', 'Rahman')) }}</span></div>
            <div>{</div>
            <div>&nbsp;&nbsp;<span class="c-blue">public</span> <span class="c-cyan">string</span> $role =</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'{!! $s('role') !!}'</span>;</div>
            <div>&nbsp;</div>
            <div>&nbsp;&nbsp;<span class="c-blue">public</span> <span class="c-cyan">array</span> $tools = [</div>
            @foreach ($codeSkills as $skill)
              <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'{{ $skill->name }}'</span>,</div>
            @endforeach
            <div>&nbsp;&nbsp;];</div>
            <div>&nbsp;</div>
            <div>&nbsp;&nbsp;<span class="c-blue">public function</span> <span class="c-yellow">today</span>()</div>
            <div>&nbsp;&nbsp;{</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-blue">return</span> <span class="c-green">'{!! $s('about_passion', 'Shipping software people rely on') !!}'</span>;</div>
            <div>&nbsp;&nbsp;}</div>
            <div>}</div>
          </div>
        </div>
      </div>

      <div class="about-content reveal reveal-delay-2">
        <div class="section-tag">{!! $s('about_tag', 'A bit about me') !!}</div>
        <h2 class="section-title">{!! $s('about_heading') !!} <span class="gradient-text">{!! $s('about_accent') !!}</span></h2>
        <p class="about-text">{!! $s('about_paragraph_one') !!}</p>
        <p class="about-text">{!! $s('about_paragraph_two') !!}</p>
        <div class="about-items">
          @foreach ($lines('about_highlights') as $item)
            <div @class(['about-item', 'live-field' => $editing]) @if ($editing) contenteditable="true" spellcheck="false" data-list="about_highlights" @endif>{{ $item }}</div>
          @endforeach
          @if ($editing)
            <button type="button" class="about-item live-add" data-add="about_highlights">+</button>
          @endif
        </div>
        <a href="#contact" class="btn-primary">{!! $s('about_button', 'Let\'s talk') !!}</a>
      </div>
    </div>
  </div>
</section>

<section id="skills">
  <div class="container">
    <div class="section-tag">{!! $s('skills_tag', 'What I use') !!}</div>
    <h2 class="section-title">{!! $s('skills_heading', 'Tools I') !!} <span class="gradient-text">{!! $s('skills_accent', 'actually reach for') !!}</span></h2>
    <p class="section-desc">{!! $s('skills_intro') !!}</p>

    <div class="skills-layout">
      @forelse ($skillColumns as $column)
        <div class="skills-col reveal">
          @foreach ($column as $category => $items)
            <div class="skill-category">
              <div class="skill-cat-title">{{ $category }}</div>
              @foreach ($items as $skill)
                <div class="skill-bar-item">
                  <div class="skill-bar-header"><span class="skill-name">{{ $skill->name }}</span><span class="skill-pct">{{ $skill->percent }}%</span></div>
                  <div class="skill-track"><div class="skill-fill" data-width="{{ $skill->percent }}"></div></div>
                </div>
              @endforeach
            </div>
          @endforeach
        </div>
      @empty
        <p class="section-desc">Skills will show here once they are added in the admin.</p>
      @endforelse
    </div>
  </div>
</section>

<section id="services">
  <div class="container">
    <div class="section-tag">{!! $s('services_tag', 'How I can help') !!}</div>
    <h2 class="section-title">{!! $s('services_heading', 'Work I') !!} <span class="gradient-text">{!! $s('services_accent', 'take on') !!}</span></h2>
    <p class="section-desc">{!! $s('services_intro') !!}</p>

    <div class="services-grid">
      @foreach ($services as $service)
        <div class="service-card reveal">
          <div class="service-icon">{{ $service->icon }}</div>
          <div class="service-num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
          <div class="service-title">{{ $service->title }}</div>
          <div class="service-desc">{{ $service->description }}</div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section id="experience">
  <div class="container">
    <div class="section-tag">{!! $s('experience_tag', 'Work') !!}</div>
    <h2 class="section-title">{!! $s('experience_heading', 'Where I\'ve') !!} <span class="gradient-text">{!! $s('experience_accent', 'been writing code') !!}</span></h2>
    <p class="section-desc">{!! $s('experience_intro') !!}</p>

    <div class="timeline">
      @foreach ($experiences as $experience)
        <div class="timeline-item reveal">
          <div class="timeline-dot"></div>
          <div class="timeline-period">{{ $experience->period }}</div>
          <div class="timeline-title">{{ $experience->title }}</div>
          <div class="timeline-company">{{ $experience->company }}</div>
          <div class="timeline-desc">{{ $experience->description }}</div>
          <div class="timeline-tags">
            @foreach ($experience->tags ?? [] as $tag)
              <span class="timeline-tag">{{ $tag }}</span>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section id="projects">
  <div class="container">
    <div class="section-tag">{!! $s('projects_tag', 'Selected work') !!}</div>
    <h2 class="section-title">{!! $s('projects_heading', 'A few things') !!} <span class="gradient-text">{!! $s('projects_accent', 'I\'ve shipped') !!}</span></h2>
    <p class="section-desc">{!! $s('projects_intro') !!}</p>

    <div class="projects-grid">
      @foreach ($projects as $project)
        <div class="project-card reveal">
          <div class="project-img" style="background: {{ $project->gradient ?: 'linear-gradient(145deg, #2a2118, #4a3424)' }};">
            @if ($project->image)
              <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" class="project-photo">
            @else
              <div class="project-img-inner">{{ $project->icon }}</div>
            @endif
            <div class="proj-overlay"></div>
          </div>
          <div class="project-body">
            <div class="project-category">{{ $project->category }}</div>
            <div class="project-title">{{ $project->title }}</div>
            <div class="project-desc">{{ $project->description }}</div>
            <div class="project-techs">
              @foreach ($project->techs ?? [] as $tech)
                <span class="tech-badge">{{ $tech }}</span>
              @endforeach
            </div>
            <div class="project-links">
              @if ($project->live_url)
                <a href="{{ $project->live_url }}" class="proj-btn live" target="_blank" rel="noopener">Open it</a>
              @endif
              @if ($project->github_url)
                <a href="{{ $project->github_url }}" class="proj-btn" target="_blank" rel="noopener">GitHub</a>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

@if ($posts->isNotEmpty())
<section id="blog">
  <div class="container">
    <div class="section-tag">Blog</div>
    <h2 class="section-title">A few things I <span class="gradient-text">wrote down</span></h2>
    <div class="blog-list">
      @foreach ($posts as $post)
        <a class="blog-row" href="{{ route('blog.show', $post) }}">
          <span class="blog-date">{{ $post->published_at?->format('d M Y') }}@if($post->category)<br>{{ $post->category->label() }}@endif</span>
          <span>
            <span class="blog-title">{{ $post->title }}</span>
            <span class="blog-excerpt">{{ $post->summary() }}</span>
          </span>
        </a>
      @endforeach
    </div>
    <a href="{{ route('blog.index') }}" class="btn-secondary">All notes</a>
  </div>
</section>
@endif

<section id="contact">
  <div class="container">
    <div class="section-tag">{!! $s('contact_tag', 'Say hello') !!}</div>
    <h2 class="section-title">{!! $s('contact_heading', 'Tell me what') !!} <span class="gradient-text">{!! $s('contact_accent', 'you\'re building') !!}</span></h2>

    <div class="contact-layout">
      <div class="contact-info reveal">
        <p class="contact-intro">{!! $s('contact_intro') !!}</p>

        <div class="contact-links">
          <a href="mailto:{{ $raw('email') }}" class="contact-link">
            <div class="contact-link-icon">✉</div>
            <div>
              <div class="contact-link-text">{!! $s('email') !!}</div>
              <div class="contact-link-label">Email</div>
            </div>
          </a>
          <a href="{{ $raw('whatsapp_url') }}" class="contact-link" target="_blank" rel="noopener">
            <div class="contact-link-icon">☎</div>
            <div>
              <div class="contact-link-text">{!! $s('phone_display') !!}</div>
              <div class="contact-link-label">WhatsApp</div>
            </div>
          </a>
          <a href="{{ $raw('linkedin_url') }}" class="contact-link" target="_blank" rel="noopener">
            <div class="contact-link-icon">in</div>
            <div>
              <div class="contact-link-text">{!! $s('linkedin_label') !!}</div>
              <div class="contact-link-label">LinkedIn</div>
            </div>
          </a>
          <a href="{{ $raw('github_url') }}" class="contact-link" target="_blank" rel="noopener">
            <div class="contact-link-icon">{ }</div>
            <div>
              <div class="contact-link-text">{!! $s('github_label') !!}</div>
              <div class="contact-link-label">GitHub</div>
            </div>
          </a>
        </div>
      </div>

      <div class="contact-form reveal reveal-delay-2">
        <form id="contactForm">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-input" placeholder="Your name" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-input" placeholder="you@email.com" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-input" placeholder="What is this about?" required>
          </div>
          <div class="form-group">
            <label class="form-label">What do you need?</label>
            <select name="service" class="form-input form-select">
                <option value="">Pick one if you know</option>
                @foreach ($services as $service)
                  <option>{{ $service->title }}</option>
                @endforeach
                <option>Something else</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-textarea" placeholder="What should it do, and when do you need it?" required></textarea>
          </div>
          <button type="submit" class="btn-submit">Send it</button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        let btn = $('.btn-submit');
        btn.prop('disabled', true);
        $.ajax({
            url: "{{ route('contact.send') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                name: $('input[name="name"]').val(),
                email: $('input[name="email"]').val(),
                subject: $('input[name="subject"]').val(),
                service: $('select[name="service"]').val(),
                message: $('textarea[name="message"]').val()
            },
            success: function(response) {
                alert(response.message);
                $('#contactForm')[0].reset();
                btn.prop('disabled', false);
            },
            error: function(xhr) {
                alert(xhr.responseJSON?.message ?? 'Something went wrong. Try email instead.');
                btn.prop('disabled', false);
            }
        });
    });
  </script>
@endpush
