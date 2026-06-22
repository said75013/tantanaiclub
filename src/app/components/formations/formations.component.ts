import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-formations',
  imports: [CommonModule],
  templateUrl: './formations.component.html',
  styleUrl: './formations.component.css'
})
export class FormationsComponent {
  formations = [
    {
      icon: '🐍', title: 'Python pour l\'IA', level: 'Débutant',
      levelColor: 'text-blue-500 bg-blue-50 border border-blue-200',
      desc: 'Bases de Python, bibliothèques NumPy, Pandas, Matplotlib.',
      modules: 8, hours: 24, students: 67,
    },
    {
      icon: '🤖', title: 'Machine Learning', level: 'Intermédiaire',
      levelColor: 'text-blue-700 bg-blue-100 border border-blue-300',
      desc: 'Algorithmes supervisés et non supervisés, Scikit-learn, évaluation de modèles.',
      modules: 10, hours: 32, students: 45,
    },
    {
      icon: '🧠', title: 'Deep Learning', level: 'Avancé',
      levelColor: 'text-blue-900 bg-blue-100 border border-blue-400',
      desc: 'Réseaux de neurones, CNN, RNN, TensorFlow et PyTorch.',
      modules: 12, hours: 40, students: 28,
    },
    {
      icon: '💬', title: 'Prompt Engineering', level: 'Intermédiaire',
      levelColor: 'text-blue-700 bg-blue-100 border border-blue-300',
      desc: 'Maîtriser ChatGPT, Claude, Gemini. Créer des prompts efficaces.',
      modules: 6, hours: 18, students: 89,
    },
    {
      icon: '🎨', title: 'IA Générative', level: 'Intermédiaire',
      levelColor: 'text-blue-700 bg-blue-100 border border-blue-300',
      desc: 'LLM, Stable Diffusion, génération d\'images, de texte et de code.',
      modules: 8, hours: 24, students: 54,
    },
    {
      icon: '⚡', title: 'Angular & Spring Boot', level: 'Avancé',
      levelColor: 'text-blue-900 bg-blue-100 border border-blue-400',
      desc: 'Développement full-stack moderne pour applications IA. JWT, REST API.',
      modules: 14, hours: 48, students: 33,
    },
  ];

  activeFilter = 'Tous';
  filters = ['Tous', 'Débutant', 'Intermédiaire', 'Avancé'];

  get filtered() {
    if (this.activeFilter === 'Tous') return this.formations;
    return this.formations.filter(f => f.level === this.activeFilter);
  }
}
