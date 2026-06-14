import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-hero',
  imports: [CommonModule],
  templateUrl: './hero.component.html',
  styleUrl: './hero.component.css'
})
export class HeroComponent {
  techs = [
    { icon: '🐍', name: 'Python' },
    { icon: '🤖', name: 'Machine Learning' },
    { icon: '🧠', name: 'Deep Learning' },
    { icon: '⚡', name: 'Angular' },
    { icon: '🌱', name: 'Spring Boot' },
    { icon: '☁️', name: 'Azure AI' },
    { icon: '💬', name: 'ChatGPT' },
  ];

  join() {
    document.querySelector('#contact')?.scrollIntoView({ behavior: 'smooth' });
  }

  explore() {
    document.querySelector('#formations')?.scrollIntoView({ behavior: 'smooth' });
  }
}