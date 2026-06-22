import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';

export interface Article {
  id: number;
  title: string;
  slug: string;
  excerpt: string;
  author: string;
  category: string;
  icon: string;
  read_time: string;
  featured: number;
  created_at: string;
}

export interface MemberForm {
  full_name: string;
  email: string;
  password: string;
  phone?: string;
  city?: string;
  level?: string;
  interests?: string[];
}

export interface ContactForm {
  name: string;
  email: string;
  subject: string;
  message: string;
}

@Injectable({ providedIn: 'root' })
export class ApiService {
  private http = inject(HttpClient);
  private base = environment.apiUrl;

  getArticles(params?: { category?: string; featured?: boolean; limit?: number }): Observable<any> {
    const qp: Record<string, string> = {};
    if (params?.category) qp['category'] = params.category;
    if (params?.featured) qp['featured'] = '1';
    if (params?.limit) qp['limit'] = String(params.limit);
    return this.http.get(`${this.base}/articles.php`, { params: qp });
  }

  getArticle(id: number): Observable<any> {
    return this.http.get(`${this.base}/articles.php`, { params: { id: String(id) } });
  }

  registerMember(form: MemberForm): Observable<any> {
    return this.http.post(`${this.base}/members.php`, form);
  }

  submitContact(form: ContactForm): Observable<any> {
    return this.http.post(`${this.base}/contact.php`, form);
  }

  logVisit(page: string): Observable<any> {
    return this.http.post(`${this.base}/log.php`, {
      page,
      referer: document.referrer,
    });
  }
}
